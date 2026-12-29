ALTER TABLE `orders`
  MODIFY COLUMN `status` enum(
    'new',
    'awaiting_technician',
    'in_diagnostics',
    'awaiting_customer',
    'awaiting_payment',
    'awaiting_delivery',
    'in_repair',
    'ready_for_pickup',
    'processing',
    'shipped',
    'completed',
    'cancellation_pending',
    'cancelled'
  ) NOT NULL DEFAULT 'new';
