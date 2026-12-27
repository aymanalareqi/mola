# Ministry of Legal Affairs Website Data Model

This is a proposed Laravel data model based on the ministry website's Figma screens. Each table identifies what the design shows, which content columns store translations, and which fields or relationships support the feature. Prototype overlays such as search results and the photo viewer reuse the underlying content records. [Figma website screens](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=2-2)

## Field and translation conventions

- Give each attribute listed under **Translatable JSON columns** its own Laravel migration column using `$table->json('field_name')`. Each column holds translations keyed by locale, for example `{"ar":"دليل الخدمات","en":"Service Guide"}`. Use `nullable()` when the entire field is optional.
- On the corresponding Eloquent models, use Spatie's `HasTranslations` trait and list the JSON attributes in `$translatable`. Register `FilamentTranslatableFieldsPlugin` from `alareqi/filament-translatable-fields` on the admin panel for `ar` and `en`. Apply `->translatable()` to the corresponding Filament form fields and, where used, table columns and infolist entries. Sharqiah locks `v2.0.15`, whose installed manifest declares support for Filament 5 and Laravel 13. [Alareqi package](https://github.com/aymanalareqi/filament-translatable-fields) · [Spatie JSON column setup](https://spatie.be/docs/laravel-translatable/v6/installation-setup)
- Keep UI labels and fixed enum labels in Laravel's `lang/ar.json` and `lang/en.json`. Use shared scalar columns for keys, slugs, reference numbers, dates, prices, file references, and foreign keys. Keep names and messages supplied by visitors in the submitted language. A field such as `phone_numbers` may use a JSON list for structure, independent of the locale-keyed translation maps.
- Define required languages and display fallbacks for each feature before implementing it. Preserve saved translations during partial edits. Apply search and sort to the selected JSON locale and any agreed fallback at the query level so results and pagination stay consistent.
- Use `id`, `created_at`, and `updated_at` for regular tables. Add `sort_order` where editors control display order and a stable `slug` where a record has its own public URL. Store document numbers and article references as strings to preserve leading zeros and suffixes. Use numeric years for filters, derived from a date when one is available. Use `date` for document dates and `datetime` for publication and transaction timestamps.
- Store uploaded file paths on the records that own them, using columns such as `image_path` and `pdf_path`. Store localized captions and alt text on the record that uses the asset. Keep paid Gazette files private and authorize downloads after payment is verified.
- Use `status` and `published_at` where editorial content needs a draft and publication workflow. Derive values such as photo counts and the weekday from the underlying records.

## Homepage and shared website content

| Model | Figma evidence | Translatable JSON columns | Other columns and relationships |
| --- | --- | --- | --- |
| `HomeSlide` | Hero headline, introduction, image, call-to-action label, and slide navigation. | `title`, `summary`, `action_label` | `image_path`, `action_url` or an internal page reference, `sort_order`, `published`. |
| `HomeQuickLink` | Quick-link title, description, uploaded SVG icon, order, and a dark card style on hover. [Quick access](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=380-4817) | `title`, `description` | `icon_path` on the uploads disk, nullable `target_url`, `sort_order`, `published`. Sample cards use fixed IDs 1–4. |
| `HomeIndicator` | Indicator value and label beneath a shared heading and introduction. | `label` | `value`, `sort_order`. Derive figures from their source where appropriate or store approved editorial values. Store the shared heading and introduction in `SiteSettings`. |
| `AwarenessMessage` | Awareness message title, summary, and details link. | `title`, `summary` | `target_url` or `content_page_id`, `sort_order`, `published`. |
| `Setting` | Ministry name, footer introduction, and public contact information. | The `value` JSON column holds translations for `site_name`, `footer_description`, `address`, and `working_hours`. | One row per unique `key`, with a JSON `value` and a `group` matching the General, Contact Information, or Social Media Links tab. Other keys include `email`, `phones`, `map_url`, and `social_links`. The installed brand logos are shared assets. |
| `MenuItem` | Link label, destination, and header or footer grouping. | `label` | For links managed in the admin panel, use `location`, `parent_id`, `target_url`, `sort_order`, `published`. Keep fixed navigation in configuration. |

Homepage news and publication cards reuse their respective models. Use `is_featured` or editorial ordering to choose displayed records. Search and slide navigation operate on the existing content. [Full homepage](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=380-4475) · [Alternate hero frame](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=846-8969)

## Ministry and organizational structure

| Model | Figma evidence | Translatable JSON columns | Other columns and relationships |
| --- | --- | --- | --- |
| `ContentPage` | Ministry overview, vision, mission, values, Minister's message, biography, responsibilities, organization, and departments. | `title`, `summary`; localized text within each Mason brick | `slug`, `published`, and Mason's ordered `content` JSON document. Editors manage the six original URLs and custom pages under `/ministry/{slug}` in one resource. Published pages use `icon_path` and `sort_order` in the section navigation. |
| `MinisterProfile` | Name, position, portrait, and summary. | `full_name`, `title`, `summary` | `portrait_path`, `is_current`. |
| `MinisterBiographySection` | Biographical details, qualifications, experience, consultations, contributions, and training. | `heading`, `body` | `minister_profile_id`, `sort_order`. Use the approved biography text. Separate birth date or place only if editorial requirements call for dedicated fields. |
| `MinistryMandate` | Ordered, numbered statements of the ministry's responsibilities. | `body` | `number`, `sort_order`, optional `published`. |
| `OrganizationUnit` | The Minister, council, office, sectors, departments, and branches shown as a hierarchy. | `name`, `description` when a unit has a detail page | `parent_id`, `unit_type`, `sort_order`. The self-referencing relationship builds the hierarchy. The design shows a navigation link for sectors and departments, with most of the available detail in the organizational chart. |

[Ministry overview](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=152-352) · [Minister's message](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=161-553) · [Minister's biography](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=397-5560) · [Ministry mandates](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=167-900) · [Organizational chart](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=174-1381)

## Legislation, the Constitution, and the legal reader

| Model | Figma evidence | Translatable JSON columns | Other columns and relationships |
| --- | --- | --- | --- |
| `LegalDocument` | Document title and type, law or regulation number, issuing authority, issue year, summary, structured text, and PDF. Covers the Constitution, laws, regulations, decisions, agreements, and treaties. | `title`, `summary` | `slug`, `document_type_id`, `issuing_organization_id`, `document_number` and `issued_year` where applicable, optional `issued_on`, `pdf_path`, `status`, `published_at`. Text is stored in related articles. |
| `LegalDocumentType` | Types such as law, executive regulation, decision, agreement, treaty, and memorandum of understanding. | `name` for editable types | `key`, optional `parent_id`, `sort_order`. If types are fixed, use an enum with UI translations. Confirm the final grouping for regional and bilateral agreements and Yemen-specific decisions. |
| `LegislationCategory` | Categories for laws, agreements, and treaties. | `name` | `legislation_categories.catalog` identifies the section. Documents reference `category_id`. The laws-in-force document-type filter uses these categories. |
| `LegislationDocumentType` | Document types for regulations, agreements, and treaties. | `name` | `legislation_document_types.catalog` identifies the section. Documents reference `document_type_id`. A regulation can reference one law via `implemented_law_id`. |
| `LegalDocument` international metadata | Agreements and treaties share a document structure and retain distinct catalogs. | `subject` | `legal_documents.catalog` identifies the section and scopes both lookups. International documents also store `signed_year` and `ratification_status`. Parties link to `Organization` through `agreement_parties`. |
| `Organization` | Issuing authorities, agreement parties, and organizations associated with library items. | `name`, optional `short_name` | Optional shared `slug` when an organization has a page and `organization_type` when classification is needed. |
| `LegalSection` | Parts and chapters, their numbers and headings, and the order used in the reader and table of contents. | `title` | `legal_document_id`, `parent_id`, `section_type`, `number`, `sort_order`. The self-reference supports nested parts and chapters. |
| `LegalArticle` | Article number, optional heading, body, and previous and next links. | `title`, `body` | `legal_document_id`, optional `legal_section_id`, `number`, `sort_order`. Build the table of contents and links from these fields. Choose uniqueness constraints that reflect each document's numbering. |
| `TreatyDetails` | Year of signing, subject area, ratification status, and parties. | `subject` | `legal_document_id`, `signed_year`, optional `signed_on`, `ratification_status`. Use a shared status value and translate its display label. |
| `TreatyParty` | Named parties to an agreement. | — | `legal_document_id`, `organization_id`, and optional `sort_order`. Party names come from the related organization. |
| `LegalDocumentRelation` | A regulation example references the law it implements. | — | For editable document links, use `source_document_id`, `target_document_id`, `relation_type`. Confirm official relationship types and amendment metadata. |

Authority, type, and year filters use the document fields. The reader searches by article number or keywords using the document and article records. Printing, sharing, and copying use published content. [Constitution reader](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=179-2809) · [Table of contents](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=212-2046) · [Laws](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=212-2338) · [Law details](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=216-2810) · [Regulation details](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=224-2090) · [Agreements and treaties](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=224-2296) · [Agreement details](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=224-2567)

## Official Gazette and paid downloads

| Model | Figma evidence | Translatable JSON columns | Other columns and relationships |
| --- | --- | --- | --- |
| `GazetteIssue` | Issue number, title, publication date, description, cover, and download. | `title`, `description` | `issue_number`, `slug`, `published_on`, `cover_path`, private `pdf_path`, and `published`. The homepage and archive show active issues dated today or earlier. Add `issue_type`, pricing, and currency if required for paid downloads. |
| `GazettePurchase` | The purchase dialog requires full name, email, and payment method and displays the issue title and price. The success screen shows an invoice sent by email with access to the download. | — | `gazette_issue_id`, `buyer_name`, `buyer_email`, `payment_method`, `amount_minor`, `currency_code`, `status`, `paid_at`, `invoice_reference`, `invoice_sent_at`. Snapshot the price at purchase and verify payment before issuing the invoice or download link. |
| `GazettePaymentAttempt` | Payment method selection and a prototype success state. | — | If the gateway supports retries, use `gazette_purchase_id`, `provider`, `provider_reference`, and `status` for separate attempts. Confirm gateway-specific methods, failure and refund states, and download link duration. |

The Figma price is sample content. The final price, payment methods, and download access come from approved system data. Legal documents can be linked to their Gazette issue once the source of those associations is confirmed. [Gazette introduction](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=320-3620) · [Issue archive](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=874-25087) · [Issue details](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=437-6884) · [Purchase fields](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=626-10105)

## Publications and legal library

| Model | Figma evidence | Translatable JSON columns | Other columns and relationships |
| --- | --- | --- | --- |
| `Publication` | Searchable cards for studies and research and for legal guides and bulletins. | `title`, `summary` | `type`, `slug`, `cover_path` on the uploads disk, and optional private `file_path`. A blank `published_at` is a draft, and future dates schedule publication. Public downloads are available only for eligible published records. Gazette issues use `GazetteIssue`. The archive and statistics designs describe future sections. |
| `LibraryItem` | Reference title, description, cover, category, publication year, organization, and optional download. The search field mentions title, author, or subject. | `title`, `summary`, `author_name`, `subject` | `cover_path`, `library_category_id`, `organization_id`, `publication_year`, optional private `file_path`, and `published_at` for publishing or scheduling. A null publication date is a draft. The public library filters by category, organization, and publication year. |
| `LibraryCategory` | Legal book, reference book, academic journal, and institutional reference filters. | `name` | `key`, `sort_order`. The panel manages these records separately from references. A category must be unlinked before it can be deleted. |

[Research](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=264-4728) · [Statistics](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=276-3345) · [Guides and bulletins](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=278-3614) · [Publication archive](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=276-2955) · [Legal library](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=320-3902) · [Library categories](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=614-8244) · [Unavailable download](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=614-8138)

## Media center

| Model | Figma evidence | Translatable JSON columns | Other columns and relationships |
| --- | --- | --- | --- |
| `MediaPost` | News, events, and press releases with titles, dates, images for news and events, and article text or release summaries. | `title`, `summary`, `body` | `type`, `slug`, `cover_path`, `published_at`, `status`. News stores ordered attachments in `news_images` (uploads disk paths) and `news_videos` (each clip uses a private upload or YouTube ID). Events can store an optional `event_on` date and display the publication date when it is omitted. The three types share `media_posts` and have separate Filament resources and permissions. |
| `GalleryAlbum` | Album title, cover, date, description, and photo count. | `title`, `description` | `slug`, `cover_path`, `published_at`. A blank publication date keeps the album in draft. Photo count is calculated from the related photos. |
| `GalleryPhoto` | Ordered album photos and the photo viewer. | `alt_text`, `caption` where available | `gallery_album_id`, `image_path`, `sort_order`. The current photo and viewer state belong to the interface. |
| `GalleryVideo` | Video title, thumbnail, publication date, description, and player. | `title`, `description` | `slug`, `thumbnail_path`, `published_at`, and either a private `video_path` or a validated `youtube_id`. The local file supports range requests through the published video route. |

[News](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=327-3743) · [News details](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=344-4806) · [Events](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=359-5816) · [Press releases](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=372-7403) · [Photo gallery](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=359-5441) · [Album details](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=418-7330) · [Video gallery](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=368-7054) · [Video details](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=421-7618)

## Electronic services and contact

| Model | Figma evidence | Translatable JSON columns | Other columns and relationships |
| --- | --- | --- | --- |
| `ElectronicService` | Service title, directory summary, detail text, image, and a request button. Examples include document certification, draft-law review, and a navigation link for legal consultation. | `title`, `summary`, `body` | `slug`, `image_path`, `sort_order`, `status`, optional `request_url` for an approved external destination. Confirm the submission workflow and fields before defining `ServiceRequest` for an internal flow. |
| `ContactMessage` | Required full name, email, subject, and message, plus an optional phone number. | — | `full_name`, `email`, `subject`, optional `phone`, `message`, and nullable `handled_at` for the Filament inbox. |
| `Setting` | Address, map link, phone numbers, email, office hours, and social media links. | Values for `address` and `working_hours`. | Contact and social settings are grouped per tab. Only configured social links appear on the site. Existing locale strings and `config/contact.php` provide initial defaults for unset keys. |

[Service directory](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=239-3175) · [Service details and request button](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=447-5940) · [Contact form and details](https://www.figma.com/design/CeS20KNkQgjvpRZsWFyEZe?node-id=372-7887)

## Decisions to confirm before implementation

| Area | Decision to confirm |
| --- | --- |
| Services | Who receives requests, the forms and attachments required for each service, and whether legal consultation is its own service or a type of inquiry. |
| Official Gazette | Payment provider, available methods, issue pricing, invoice handling, and access rules after payment. |
| Legal content | Source of official files, final document types, amendment metadata, links to issues of publication, and whether the Constitution needs edition history. |
| Publications | What the statistics page will publish, which materials are managed in the panel, and the library's file and download-link policy. |
| Editorial workflow and languages | Which fields are required in Arabic and English, public fallback rules, and which pages and navigation items are managed in the panel. |

Use the existing `Admin` accounts and Shield roles for panel users. The contact and issue purchase screens accept visitor details directly, so each can have independent submissions if the approved workflow does not require a visitor account.
