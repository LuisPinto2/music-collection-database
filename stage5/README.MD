### Architectural Decisions: Using `GET` for Catalog Search Filters

The catalog filtering system (`albums.php`) uses the HTTP `GET` method instead of `POST` for the following reasons:

1. **Shareable and Bookmarkable URLs:** Filter parameters are encoded in the query string (e.g., `albums.php?artist=Pink+Floyd&type=Studio`), allowing users to bookmark or share direct links with active search states preserved.
2. **Seamless Browser Navigation:** Users can reload the page (`F5`) or use the browser's Back button without triggering "Confirm Form Resubmission" warnings associated with `POST` requests.
3. **HTTP Semantics (Idempotency):** Filtering is a read-only operation that does not modify server or database state, adhering to standard HTTP semantics (`GET` for retrieval, `POST` for state-changing CRUD mutations).
4. **Simplified AJAX Integration:** Enables the frontend to reuse the exact same endpoint for asynchronous live-search requests simply by appending `&ajax=1` to the serialized query string.
