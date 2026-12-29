<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\DB\Connection;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Throwable;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderOffer;
use App\Models\PurchaseOrderDetail;
use App\Models\BuybackOrderDetail;
use App\Models\ServiceOrderDetail;
use App\Models\User;
use DateTimeImmutable;
use LogicException;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 *
 * This controller includes actions that are accessible to all users, including a default landing page and a contact
 * page. It provides a mechanism for authorizing actions based on user permissions.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * Panel actions require an authenticated user; other actions remain public.
     *
     * @param string $action The action name to authorize.
     * @return bool Returns true, allowing all actions.
     */
    public function authorize(Request $request, string $action): bool
    {
        if (in_array($action, [
            'panel',
            'panel_orders',
            'order_form',
            'createOrder',
            'quickPurchase',
            'panel_history',
            'panel_settings',
            'acceptPriceOffer',
            'rejectPriceOffer',
            'cancelOrder',
        ], true)) {
            return $this->user->isLoggedIn();
        }

        return true;
    }

    /**
     * Displays the default home page.
     *
     * This action serves the main HTML view of the home page.
     *
     * @return Response The response object containing the rendered HTML for the home page.
     */
    public function index(Request $request): Response
    {
        $categories = Category::getAll();
        $products = Product::getAll();
        $isLoggedIn = $this->user->isLoggedIn();
        $quickOrderCsrfToken = $isLoggedIn ? $this->getQuickOrderToken() : null;
        return $this->html(compact('categories', 'products', 'isLoggedIn', 'quickOrderCsrfToken'));
    }

    public function categoryProducts(Request $request): Response
    {
        $categoryId = $request->get('category');
        if (!is_string($categoryId) || ($categoryId !== 'all'
            && (!ctype_digit($categoryId) || (int) $categoryId < 1))
        ) {
            return $this->json(['error' => 'Vybraná kategória nie je platná.'])->setStatusCode(400);
        }

        $categories = Category::getAll();
        $categoryNames = [];
        foreach ($categories as $category) {
            $id = $category->getId();
            if ($id !== null) {
                $categoryNames[$id] = $category->getName() ?? '';
            }
        }

        if ($categoryId !== 'all' && !array_key_exists((int) $categoryId, $categoryNames)) {
            return $this->json(['error' => 'Vybraná kategória neexistuje.'])->setStatusCode(404);
        }

        $products = $categoryId === 'all'
            ? Product::getAll('category_id IS NOT NULL')
            : Product::getAll('category_id = ?', [(int) $categoryId]);

        $productData = array_map(
            static function (Product $product) use ($categoryNames): array {
                $productCategoryId = $product->getCategoryId();

                return [
                    'id' => $product->getId(),
                    'categoryId' => $productCategoryId,
                    'categoryName' => $productCategoryId === null
                        ? ''
                        : ($categoryNames[$productCategoryId] ?? ''),
                    'name' => $product->getName(),
                    'parameters' => $product->getParameters(),
                    'price' => $product->getPrice(),
                    'image' => $product->getImage(),
                ];
            },
            $products
        );

        return $this->json(['products' => $productData]);
    }



    //** Ďalšie routing funkcie */
    public function panel_orders(Request $request): Response
    {
        $userId = $this->user->getId();
        $orders = Order::getForUser($userId, true);
        $details = array_merge(
            ServiceOrderDetail::getForUser($userId),
            BuybackOrderDetail::getForUser($userId),
            PurchaseOrderDetail::getForUser($userId)
        );

        $orderDetailsById = [];
        foreach ($details as $orderDetail) {
            $orderId = $orderDetail->getOrderId();
            if ($orderId !== null) {
                $orderDetailsById[$orderId] = $orderDetail;
            }
        }

        $offersByOrderId = [];
        foreach (OrderOffer::getForUser($userId) as $offer) {
            $orderId = $offer->getOrderId();
            if ($orderId !== null && !isset($offersByOrderId[$orderId])) {
                $offersByOrderId[$orderId] = $offer;
            }
        }

        $finishedOrders = Order::getForUser($userId, false);
        
        $completedPurchases = array_values(array_filter(
            $finishedOrders,
            fn(Order $order) => $order->getStatus() === Order::STATUS_COMPLETED
                && $order->getOrderType() === Order::TYPE_PURCHASE
        ));

        $completedBuybacks = array_values(array_filter(
            $finishedOrders,
            fn(Order $order) => $order->getStatus() === Order::STATUS_COMPLETED
                && $order->getOrderType() === Order::TYPE_BUYBACK
        ));

        $completedServices = array_values(array_filter(
            $finishedOrders,
            fn(Order $order) => $order->getStatus() === Order::STATUS_COMPLETED
                && $order->getOrderType() === Order::TYPE_SERVICE
        ));

        $stats = array(
            'completedPurchasesCount' => count($completedPurchases),
            'completedBuybacksCount' => count($completedBuybacks),
            'completedServicesCount' => count($completedServices),
        );


        return $this->html(compact('orders', 'orderDetailsById', 'offersByOrderId', 'stats'));
    }

    public function order_form(Request $request): Response
    {
        $userId = $this->user->getId();
        $customer = $userId === null ? null : User::getOne($userId);
        if ($customer === null) {
            return $this->redirect($this->url('auth.login'));
        }

        $csrfToken = $this->getOrderFormToken();
        $canCreateOrder = $this->availableDeliveryInformation($customer);
        $error = $canCreateOrder
            ? null
            : 'Pred vytvorením objednávky doplň doručovacie údaje vo svojom profile.';
        $form = [
            'order_type' => Order::TYPE_SERVICE,
            'device_name' => '',
            'description' => '',
            'pickup_at' => '',
        ];

        return $this->html(compact('customer', 'csrfToken', 'error', 'form', 'canCreateOrder'));
    }

    private function availableDeliveryInformation(User $customer): bool
    {
        return !empty($customer->getName())
            && !empty($customer->getEmail())
            && !empty($customer->getPhone())
            && !empty($customer->getStreet())
            && !empty($customer->getZip())
            && !empty($customer->getCity())
            && !empty($customer->getCountry());
    }

    public function createOrder(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('home.order_form'));
        }

        $userId = $this->user->getId();
        $customer = $userId === null ? null : User::getOne($userId);
        if ($customer === null) {
            return $this->redirect($this->url('auth.login'));
        }
        $userId = $customer->getId();
        if ($userId === null || $userId < 1) {
            return $this->redirect($this->url('auth.login'));
        }
        if (!$this->availableDeliveryInformation($customer)) {
            return $this->redirect($this->url('home.order_form'));
        }

        $canCreateOrder = true;
        $csrfToken = $this->getOrderFormToken();
        $form = [
            'order_type' => '',
            'device_name' => '',
            'description' => '',
            'pickup_at' => '',
        ];
        $error = null;

        foreach (array_keys($form) as $field) {
            $value = $request->value($field);
            if (!is_string($value)) {
                $error = 'Formulár obsahuje neplatné údaje. Skontroluj zadané hodnoty.';
                break;
            }
            $form[$field] = trim($value);
        }

        $submittedToken = $request->value('csrf_token');
        if ($error === null
            && (!is_string($submittedToken) || !hash_equals($csrfToken, $submittedToken))
        ) {
            $error = 'Platnosť formulára vypršala. Obnov stránku a skús to znova.';
        }

        if ($error === null && !in_array($form['order_type'], [Order::TYPE_SERVICE, Order::TYPE_BUYBACK], true)) {
            $error = 'Vyber servis alebo výkup zariadenia.';
        } elseif ($error === null && (mb_strlen($form['device_name']) < 2 || mb_strlen($form['device_name']) > 100)) {
            $error = 'Názov zariadenia musí mať 2 až 100 znakov.';
        } elseif ($error === null && (mb_strlen($form['description']) < 10 || mb_strlen($form['description']) > 5000)) {
            $error = 'Opis musí mať 10 až 5000 znakov.';
        }

        $pickupAt = null;
        if ($error === null && $form['pickup_at'] !== '') {
            $pickupDate = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $form['pickup_at']);
            if ($pickupDate === false
                || $pickupDate->format('Y-m-d\TH:i') !== $form['pickup_at']
                || $pickupDate <= new DateTimeImmutable()
            ) {
                $error = 'Zvoľ platný termín vyzdvihnutia v budúcnosti alebo nechaj pole prázdne.';
            } else {
                $pickupAt = $pickupDate->format('Y-m-d H:i:s');
            }
        }

        if ($error !== null) {
            return $this->html(
                compact('customer', 'csrfToken', 'error', 'form', 'canCreateOrder'),
                'order_form'
            );
        }

        $order = new Order();
        $order->setUserId($userId);
        $order->setOrderType($form['order_type']);

        $connection = Connection::getInstance();
        $connection->beginTransaction();
        try {
            $order->save();
            $orderId = $order->getId();
            if ($orderId === null) {
                throw new LogicException('Order ID was not generated after saving the order.');
            }

            if ($form['order_type'] === Order::TYPE_SERVICE) {
                $details = new ServiceOrderDetail();
                $details->setOrderId($orderId);
                $details->setDeviceName($form['device_name']);
                $details->setProblemDescription($form['description']);
                $details->setPickupAt($pickupAt);
                $details->save();
            } else {
                $details = new BuybackOrderDetail();
                $details->setOrderId($orderId);
                $details->setDeviceName($form['device_name']);
                $details->setDeviceDescription($form['description']);
                $details->setPickupAt($pickupAt);
                $details->save();
            }

            $connection->commit();
            $this->app->getSession()->remove('home.order_form.csrf');
        } catch (Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        }

        return $this->redirect($this->url('home.panel_orders'));
    }

    public function quickPurchase(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->json(['error' => 'Objednávku možno vytvoriť iba odoslaním požiadavky.'])
                ->setStatusCode(405);
        }

        $userId = $this->user->getId();
        $customer = $userId === null ? null : User::getOne($userId);
        $customerId = $customer?->getId();
        if ($customerId === null || $customerId < 1) {
            return $this->json(['error' => 'Prihlás sa a skús objednávku vytvoriť znova.'])
                ->setStatusCode(401);
        }
        if (!$this->availableDeliveryInformation($customer)) {
            return $this->json([
                'redirectUrl' => $this->url('home.panel_settings'),
                'message' => 'Pred vytvorením objednávky doplň doručovacie údaje vo svojom profile.',
            ]);
        }

        $submittedToken = $request->post('csrf_token');
        if (!is_string($submittedToken) || !hash_equals($this->getQuickOrderToken(), $submittedToken)) {
            return $this->json(['error' => 'Platnosť požiadavky vypršala. Obnov stránku a skús to znova.'])
                ->setStatusCode(403);
        }

        $productId = $request->post('product_id');
        if (!is_string($productId) || !ctype_digit($productId) || (int) $productId < 1) {
            return $this->json(['error' => 'Vybraný produkt nie je platný.'])
                ->setStatusCode(400);
        }

        $product = Product::getOne((int) $productId);
        if ($product === null) {
            return $this->json(['error' => 'Vybraný produkt už nie je dostupný.'])
                ->setStatusCode(404);
        }

        $order = new Order();
        $order->setUserId($customerId);
        $order->setOrderType(Order::TYPE_PURCHASE);

        $connection = Connection::getInstance();
        $connection->beginTransaction();
        try {
            $order->save();
            $orderId = $order->getId();
            if ($orderId === null) {
                throw new LogicException('Order ID was not generated after saving the order.');
            }

            $details = new PurchaseOrderDetail();
            $details->setOrderId($orderId);
            $details->setProductId($product->getId());
            $details->setProductName($product->getName());
            $details->setUnitPrice($product->getPrice());
            $details->save();

            $connection->commit();
        } catch (Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        }

        return $this->json(['redirectUrl' => $this->url('home.panel_orders')]);
    }

    public function panel_history(Request $request): Response
    {
        $userId = $this->user->getId();
        $orders = Order::getForUser($userId, false);
        $details = array_merge(
            ServiceOrderDetail::getForUser($userId),
            BuybackOrderDetail::getForUser($userId),
            PurchaseOrderDetail::getForUser($userId)
        );

        $orderDetailsById = [];
            foreach ($details as $orderDetail) {
                $orderId = $orderDetail->getOrderId();
                if ($orderId !== null) {
                    $orderDetailsById[$orderId] = $orderDetail;
                }
            }

        return $this->html(compact('orders', 'orderDetailsById'));
    }

    public function panel_settings(Request $request): Response
    {
        $user = User::getOne($this->user->getId());
        if ($user === null) {
            return $this->redirect($this->url('auth.login'));
        }

        $error = null;
        $session = $this->app->getSession();
        $success = $session->get('home.panel_settings.success');
        $session->remove('home.panel_settings.success');
        $success = is_string($success) ? $success : null;
        $passwordCsrfToken = $this->getPasswordChangeToken();
        $submittedProfile = null;
        if ($request->isPost() && $request->value('settings_section') === 'profile') {
            $submittedProfile = [
                'full_name' => trim((string) ($request->value('full_name') ?? '')),
                'email' => trim((string) ($request->value('email') ?? '')),
                'phone' => trim((string) ($request->value('phone') ?? '')),
            ];

            if ($submittedProfile['full_name'] === '') {
                $error = 'Meno a priezvisko je povinné.';
            } elseif ($submittedProfile['email'] !== ''
                && filter_var($submittedProfile['email'], FILTER_VALIDATE_EMAIL) === false
            ) {
                $error = 'Zadajte platnú e-mailovú adresu.';
            } else {
                $user->setFullName($submittedProfile['full_name']);
                $user->setEmail($submittedProfile['email'] ?: null);
                $user->setPhone($submittedProfile['phone']);
                $user->save();

                return $this->redirect($this->url('home.panel_settings'));
            }
        } elseif ($request->isPost() && $request->value('settings_section') === 'address') {
            $user->setStreet((string) ($request->value('street') ?? ''));
            $user->setCity((string) ($request->value('city') ?? ''));
            $user->setZip((string) ($request->value('zip') ?? ''));
            $user->setCountry((string) ($request->value('country') ?? ''));
            $user->setCompanyInfo((string) ($request->value('company_info') ?? ''));
            $user->save();

            return $this->redirect($this->url('home.panel_settings'));
        } elseif ($request->isPost() && $request->post('settings_section') === 'password') {
            $submittedToken = $request->post('password_csrf_token');
            $currentPassword = $request->post('current_password');
            $newPassword = $request->post('new_password');
            $confirmPassword = $request->post('confirm_password');
            $passwordHash = $user->getPassword();

            if (!is_string($submittedToken)
                || !hash_equals($passwordCsrfToken, $submittedToken)
            ) {
                $error = 'Platnosť formulára vypršala. Obnov stránku a skús to znova.';
            } elseif (!is_string($currentPassword)
                || !is_string($newPassword)
                || !is_string($confirmPassword)
            ) {
                $error = 'Vyplň všetky polia na zmenu hesla.';
            } elseif (!is_string($passwordHash) || !password_verify($currentPassword, $passwordHash)) {
                $error = 'Súčasné heslo nie je správne.';
            } elseif (mb_strlen($newPassword) < 8) {
                $error = 'Nové heslo musí mať aspoň 8 znakov.';
            } elseif (strlen($newPassword) > 72) {
                $error = 'Nové heslo môže mať najviac 72 bajtov.';
            } elseif (!hash_equals($newPassword, $confirmPassword)) {
                $error = 'Nové heslá sa nezhodujú.';
            } else {
                $user->setPassword(password_hash($newPassword, PASSWORD_DEFAULT));
                $user->save();

                $session->remove('home.panel_settings.password_csrf');
                $session->set('home.panel_settings.success', 'Heslo bolo úspešne zmenené.');
                return $this->redirect($this->url('home.panel_settings'));
            }
        }

        $points = 145;
        $level = 2;
        $nextLevelPoints = 200;
        $profile = [
            'full_name' => $user->getFullName() ?? '',
            'email' => $user->getEmail() ?? '',
            'phone' => $user->getPhone() ?? '',
        ];
        if ($submittedProfile !== null) {
            $profile = $submittedProfile;
        }

        $address = [
            'street' => $user->getStreet() ?? '',
            'city' => $user->getCity() ?? '',
            'zip' => $user->getZip() ?? '',
            'country' => $user->getCountry() ?? 'Slovensko',
            'company_info' => $user->getCompanyInfo() ?? '',
        ];

        return $this->html(compact(
            'points',
            'level',
            'nextLevelPoints',
            'profile',
            'address',
            'error',
            'success',
            'passwordCsrfToken'
        ));
    }





    //Prijatie / odmietnutie cenovej ponuky
    public function acceptPriceOffer(Request $request): Response
    {
        return $this->respondToPriceOffer($request, true);
    }

    public function rejectPriceOffer(Request $request): Response
    {
        return $this->respondToPriceOffer($request, false);
    }

    private function respondToPriceOffer(Request $request, bool $accepted): Response
    {
        $offerId = (int) ($request->value('offer_id') ?? 0);
        $offer = OrderOffer::getOne($offerId);

        if ($offer === null || $offer->getStatus() !== OrderOffer::STATUS_PENDING) {
            return $this->redirect($this->url('home.panel_orders'));
        }

        $order = Order::getOne($offer->getOrderId());
        if ($order === null
            || $order->getUserId() !== $this->user->getId()
            || $order->getStatus() !== Order::STATUS_AWAITING_CUSTOMER
            || !in_array($order->getOrderType(), [Order::TYPE_SERVICE, Order::TYPE_BUYBACK], true)
        ) {
            return $this->redirect($this->url('home.panel_orders'));
        }

        $offerStatus = $accepted ? OrderOffer::STATUS_ACCEPTED : OrderOffer::STATUS_REJECTED;
        $orderStatus = !$accepted
            ? Order::STATUS_CANCELLATION_PENDING
            : ($order->getOrderType() === Order::TYPE_SERVICE
                ? Order::STATUS_IN_REPAIR
                : Order::STATUS_AWAITING_PAYMENT);

        $connection = Connection::getInstance();
        $connection->beginTransaction();
        try {
            $offer->setStatus($offerStatus);
            $offer->setRespondedAt(date('Y-m-d H:i:s'));
            $offer->save();

            $order->setStatus($orderStatus);
            $order->save();

            $connection->commit();
        } catch (Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        }

        return $this->redirect($this->url('home.panel_orders'));
    }

    //Zrušenie objednávky
    public function cancelOrder(Request $request): Response
    {
        $orderId = (int) ($request->value('order_id') ?? 0);
        $order = Order::getOne($orderId);

        if ($order !== null
            && $order->getUserId() === $this->user->getId()
            && in_array($order->getOrderType(), [Order::TYPE_SERVICE, Order::TYPE_BUYBACK], true)
            && in_array(
                $order->getStatus(),
                [
                    Order::STATUS_AWAITING_DELIVERY,
                    Order::STATUS_AWAITING_TECHNICIAN,
                    Order::STATUS_IN_DIAGNOSTICS,
                ],
                true
            )
        ) {
            $order->setStatus(Order::STATUS_CANCELLATION_PENDING);
            $order->save();
        }

        return $this->redirect($this->url('home.panel_orders'));
    }

    private function getOrderFormToken(): string
    {
        $session = $this->app->getSession();
        $token = $session->get('home.order_form.csrf');
        if (!is_string($token) || strlen($token) !== 64) {
            $token = bin2hex(random_bytes(32));
            $session->set('home.order_form.csrf', $token);
        }

        return $token;
    }

    private function getQuickOrderToken(): string
    {
        $session = $this->app->getSession();
        $token = $session->get('home.quick_order.csrf');
        if (!is_string($token) || strlen($token) !== 64) {
            $token = bin2hex(random_bytes(32));
            $session->set('home.quick_order.csrf', $token);
        }

        return $token;
    }

    private function getPasswordChangeToken(): string
    {
        $session = $this->app->getSession();
        $token = $session->get('home.panel_settings.password_csrf');
        if (!is_string($token) || strlen($token) !== 64) {
            $token = bin2hex(random_bytes(32));
            $session->set('home.panel_settings.password_csrf', $token);
        }

        return $token;
    }

    // public function edit(Request $request): Response
    // {
    //     return $this->html();
    // }
}
