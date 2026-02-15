# Transfer Module – Simplified Implementation

The Transfer module is generally quite extensive; however, for this task, a simplified version has been implemented with the following transfer statuses:

* **Open** – the initial status upon creation
* **Transferred** – when the transfer is sent from the source warehouse
* **Received** – when it is received by the destination warehouse
* **Cancelled** – the transfer can be cancelled while still in the *Open* status
* **Untransferred** – if the transfer is in the *Transferred* stage, it can be reverted back to *Open*

For this implementation, a single price has been applied as a **shared cost** across all warehouses, while quantities are tracked per warehouse.

This represents a simplified model. In the full implementation, warehouses may have different prices and quantities, and the cost is calculated according to separate business logic.

## Additional Implementations

* Validation has been implemented to prevent transferring quantities that would result in negative stock levels, as requested.
* An **event & listener** mechanism has been added to handle quantity reductions.
* Caching has been introduced to improve performance.

## Setup Instructions

* A Postman collection is included. You can find it inside the **Postman** folder in the project.

* To run the application, execute:

```bash
php artisan migrate:seed
```
