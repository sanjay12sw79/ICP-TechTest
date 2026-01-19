## Technical Choices:
Backend (Laravel 11)
Service-Based Architecture
Business logic is encapsulated in Service classes (e.g., OrderService, ProductService) instead of controllers.
Controllers remain thin and focused on HTTP concerns

SQLite (Local Development)
Zero-configuration database for local development and testing.
Keeps setup simple while still supporting relational constraints and transactions.


Frontend (Vue 3 SPA)
Composition API
Improves component readability and reuse.
Pinia
Simple, predictable state management.
Tailwind CSS
Eliminates the need for custom CSS frameworks or heavy component libraries.



