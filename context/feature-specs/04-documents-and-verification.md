# Phase 4: Documents and Verification

## Goal
Implement a robust document management and manual verification workflow for customers. This phase enables staff to upload customer identification documents, store file metadata, and perform a review process (Verify or Reject) that serves as a required prerequisite before a booking can be finalised.

## User Flow
1. Staff navigates to the "Documents" section or a Customer's profile page.
2. Staff clicks "Upload Document", selects a Customer, a Document Type, and a physical file (e.g., JPEG, PDF).
3. The system securely stores the file via Laravel's local storage mechanism and records the metadata in the database with a `Pending` status.
4. Staff or a dedicated Verification Manager accesses a "Verification Queue" (a filtered list of Pending documents).
5. The reviewer views the document, and either clicks "Verify" or "Reject" (providing a rejection reason).
6. The document status updates. If verified, the customer becomes eligible to have their bookings confirmed.

## Scope
### In Scope
- `customer_documents` table and file metadata handling.
- Secure file upload and storage via Laravel Storage facade.
- Document list view (acting as a verification queue).
- Document detail/review view (with visual preview for images).
- Manual Verify / Reject actions.
- Linking verification state to business rules (e.g., defining what blocks a booking).

### Out of Scope
- Automated OCR (Optical Character Recognition) or automated KYC checks.
- Generating rental agreements or collecting digital signatures.
- Public-facing customer upload portal.
- Storing files in an external bucket like AWS S3 (local `storage/app/private` or `storage/app/public` is sufficient for this phase).
- Integrating with external identity verification APIs.

## Required Existing Setup
- Users table with roles.
- Branches table.
- Customers table.
- Bookings table.
- Shared Admin UI Layout.

## Data Setup Needs

### New or Updated Tables
**`customer_documents`** table
- `id` (Primary Key)
- `branch_id` (Foreign Key, required - tied to the customer's branch)
- `customer_id` (Foreign Key, required)
- `booking_id` (Foreign Key, nullable - if a document is provided specifically for one rental, e.g., a temporary insurance cover)
- `document_type` (String, index)
- `file_path` (String)
- `original_name` (String)
- `mime_type` (String)
- `file_size` (Integer)
- `status` (String, index)
- `rejection_reason` (Text, nullable)
- `verified_by` (Foreign Key, nullable)
- `verified_at` (DateTime, nullable)
- `uploaded_by` (Foreign Key, nullable)
- `timestamps()`
- `softDeletes()`

### Document Types
- `Australian Driving Licence`
- `Overseas Licence`
- `ID Proof` (Passport, State ID)
- `Customer Photo`
- `Other`

### Verification Statuses
- `Pending`: Uploaded, awaiting manual review.
- `Verified`: Reviewed and approved by staff.
- `Rejected`: Reviewed and deemed invalid or unreadable.

### Relationships
- CustomerDocument `belongsTo` Branch
- CustomerDocument `belongsTo` Customer
- CustomerDocument `belongsTo` Booking (optional)
- CustomerDocument `belongsTo` User (uploaded_by)
- CustomerDocument `belongsTo` User (verified_by)
- Customer `hasMany` CustomerDocuments

## Routes / Pages
Prefix: `/admin/documents`
- `GET /documents` - Index (Verification Queue / List)
- `GET /documents/create` - Form to upload a document
- `POST /documents` - Handle file upload and create record
- `GET /documents/{document}` - View/Review document page
- `PATCH /documents/{document}/verify` - Action to mark as Verified
- `PATCH /documents/{document}/reject` - Action to mark as Rejected (with reason)
- `DELETE /documents/{document}` - Soft delete document (optional for this phase, only if a mistake is made)

## Recommended Files
- `database/migrations/xxxx_xx_xx_xxxxxx_create_customer_documents_table.php`
- `app/Models/CustomerDocument.php`
- `app/Http/Controllers/Admin/DocumentController.php`
- `app/Http/Requests/Admin/StoreDocumentRequest.php`
- `resources/views/admin/documents/index.blade.php`
- `resources/views/admin/documents/create.blade.php`
- `resources/views/admin/documents/show.blade.php` (The Review Interface)
- `storage/app/public/documents/` (Directory structure)

## Backend Pattern Requirements
- **File Upload/Storage Rules:**
  - Files must be validated for acceptable mime types (e.g., `jpeg`, `png`, `pdf`) and a reasonable maximum size (e.g., 5MB).
  - Use `$request->file('document')->storeAs('documents/customer_id', $filename, 'public')` (or `private` disk if security requires blocking direct URL access. For this phase, assume `public` disk so we can preview them easily in the admin panel, relying on route middleware to protect the admin panel itself).
- **Validation:** Strictly isolated to `FormRequest` classes.
- **Verification Logic:** Handled cleanly in the Controller or a small Action class, ensuring `verified_by` and `verified_at` are stamped securely.

## UI Requirements
- The Index page should default to a "Verification Queue" showing only `Pending` documents, with tabs or filters to see `Verified` or `Rejected` ones.
- The Upload page should clearly show allowable file types and sizes.
- The Show/Review page must display a preview of the file (using an `<img>` tag for images or `<embed>`/`<iframe>` for PDFs).
- The Show/Review page should prominently feature large "Approve" and "Reject" buttons.
- "Reject" should trigger a modal or text area to capture the `rejection_reason`.

## Filtering and Branch Awareness
- **Admins:** Can see and verify documents for all branches.
- **Branch Users:** Can only see and verify documents belonging to customers in their own branch. The `branch_id` is inherited from the selected customer.

## Validation Rules
- `customer_id`: Required, must exist in `customers`.
- `document_type`: Required, must be one of the predefined types.
- `file`: Required on create, valid mime types (jpg, png, pdf), max size.
- `rejection_reason`: Required when status is updated to `Rejected`.

## Verification Workflow Rules
- **Blocking Logic:** A customer should be prevented from having a Booking moved to the `Active` status (meaning the car is driven away) unless they possess at least one `Verified` document of type `Australian Driving Licence` or `Overseas Licence`.
- **Multiple Documents:** Multiple documents of the same type are allowed.
- **Re-uploading:** If a document is rejected, the user should upload a *new* document rather than replacing the physical file of the old record. This preserves the rejection audit trail.

## Success Criteria
- Staff can upload a valid image or PDF and attach it to a customer.
- Staff can open the review interface, see the document preview, and mark it Verified or Rejected.
- The system correctly restricts branch managers to only seeing documents for their branch's customers.
- Uploads are securely stored in the filesystem, and metadata is accurately tracked in the database.

## Deliverables
1. `customer_documents` migration and Eloquent Model.
2. `DocumentController` managing the upload, queue list, and verification actions.
3. Blade views for uploading, queueing, and reviewing.

## Notes
- **Ambiguity Handled: Re-uploads & Replacing Files:** We will explicitly NOT replace files or database rows when a user re-uploads a rejected document. Instead, every upload creates a new `CustomerDocument` record. This guarantees a safe audit trail of what was reviewed and why it was rejected.
- **Ambiguity Handled: Document Ownership:** Documents are primarily tied to `customer_id`. While `booking_id` is included as a nullable field for future expansion (e.g., single-rental insurance waivers), standard ID verification checks will run against the Customer's global document list.
