# VN Address Pro — Checklist bàn giao

> Rà soát ngày **30/11/2026**. Mã nguồn và bản cài trên `localhost:8080` đều ở **2.0.9**. Gói cài đã được phát hành trên GitHub. Gói này gồm bản vá nạp bản dịch của WPForms Lite từ 2.0.8 và bản sửa ca kiểm thử chuyển locale trong quản trị. Phase 1–12 đã hoàn thành và kết quả kiểm thử trình duyệt của 2.0.7 được ghi trong mục 9. [Release v2.0.9](https://github.com/tuannguyen1509/vn-address-pro/releases/tag/v2.0.9).

## 1. Đọc nhanh trước khi code lại

- Plugin **VN Address Pro** do **Tunlamweb** phát triển. Phiên bản **2.0.9** được ghi trong header, đồng thời là nguồn của `VNAP_VERSION`. [Entrypoint](../vn-address-api.php), [changelog](../CHANGELOG.md).
- Gói 2.0.7 được tạo từ commit `72796bc` ngày **17/11/2026**. Mục 9 ghi kết quả xác minh gói đó, bản vá 2.0.8 và nâng cấp 8080 lên 2.0.9.
- Báo cáo 2.0.7 ghi nhận kiểm thử checkout thu gọn, CSS và VAT trên WordPress 7.1.3, WooCommerce 11.2.1 và PHP 8.3. Tại mốc bàn giao đã kiểm tra cú pháp 8 file JavaScript. Kết quả PHP, REST và trình duyệt được ghi nhận theo môi trường của từng báo cáo. [Kiểm thử 2.0.7](compact-checkout-vat.md#kiểm-tra).
- Địa chỉ mới dùng dataset hai cấp Tỉnh/Thành phố → Phường/Xã/Đặc khu. Giữ dữ liệu khách hàng và đơn hàng cũ, tránh chuyển đổi tự động hoặc suy đoán quốc gia. [Quy ước làm việc](../AGENTS.md).

### Quy ước checkbox

- `[x]`: đã có implementation hoặc đã được xác nhận trong báo cáo tương ứng.
- `[ ]`: chưa hoàn thành, chưa được chứng nhận hoặc cần thực hiện khi tiếp tục.
- Các mục **mở rộng tùy chọn** không bắt buộc phải làm hết trước khi release; cần chốt phạm vi release trước.

## 2. Các mốc đã hoàn thành

| Phase | Trạng thái | Nội dung đã có | Tài liệu |
| --- | --- | --- | --- |
| 1 | [x] | Metadata, namespace, requirements, bootstrap, lifecycle/version foundation, bảo toàn REST v1 | [Validation](phase1-validation.md) |
| 2 | [x] | Tách Controller, Service, Repository, Provider, Cache, HTTP; legacy facade | [Architecture](architecture.md), [validation](phase2-validation.md) |
| 3 | [x] | Provider validation, LKG, refresh lock, negative cache, backoff/retry có giới hạn | [Reliability](cache-reliability.md), [validation](phase3-validation.md) |
| 4 | [x] | Bundled dataset/manifest, local database, indexed repository, local-first/offline lookup | [Local dataset](local-dataset.md), [validation](phase4-validation.md) |
| 5 | [x] | Dataset check/sync, admin status, repair/reinstall, optional cron, integrity/atomic import | [Sync](dataset-sync.md), [validation](phase5-validation.md) |
| 6 | [x] | Reusable frontend component, shortcode/PHP API, shared client, reset/cache/race protection | [Frontend](frontend-component.md), [validation](phase6-validation.md) |
| 7 | [x] | WooCommerce Classic Checkout, canonical codes, server validation, CRUD persistence | [WooCommerce](woocommerce.md), [validation](phase7-validation.md) |
| 8 | [x] | Checkout Block, Store API, billing/shipping độc lập, cùng canonical metadata | [Blocks](woocommerce-blocks.md), [validation](phase8-validation.md) |
| 9 | [x] | My Account và Order Admin; giữ snapshot đơn cũ, account/order không ghi chéo | [Account](woocommerce-my-account.md), [Order Admin](woocommerce-order-admin.md), [validation](phase9-validation.md) |
| 10 | [x] | Normalization phục vụ so sánh, matching có confidence, scan/dry-run, selected apply, audit | [Normalization](address-normalization.md), [migration](legacy-migration.md), [validation](phase10-validation.md) |
| 11 | [x] | Form Integration Foundation và Contact Form 7 adapter | [Forms](form-integrations.md), [CF7](contact-form-7.md), [validation](phase11-validation.md) |
| 12 | [x] | Fluent Forms native Province/Ward fields, validation, entry/notification formatting, shared lifecycle | [Fluent Forms](fluent-forms.md), [validation](phase12-validation.md) |

Phase 10 có nền tảng migration và thao tác áp dụng theo bản ghi đã chọn. Phần rollback, xử lý ghép mã thủ công và bảng đối chiếu mã lịch sử vẫn ở mục 6.

| Phiên bản | Trạng thái | Thay đổi sau Phase 12 | Tài liệu |
| --- | --- | --- | --- |
| 2.0.1 | [x] | Quét, xem trước và áp dụng có chọn lọc khi chuyển mã tỉnh trong vùng giao hàng và địa chỉ cửa hàng | [Cấu hình vận chuyển](shipping-configuration.md) |
| 2.0.2 | [x] | Trường Địa chỉ Việt Nam cho WPForms Lite, tìm kiếm không dấu trong component và thống kê thay đổi dataset trước khi cập nhật | [WPForms](wpforms.md), [so sánh dataset](dataset-change-summary.md) |
| 2.0.3–2.0.4 | [x] | Giao diện quản trị tiếng Việt, màn hình Tổng quan, Thiết lập, Nâng cao và công tắc tích hợp | [Hướng dẫn sử dụng](huong-dan-su-dung.md), [changelog](../CHANGELOG.md) |
| 2.0.5–2.0.6 | [x] | Bố cục responsive cho form, Classic Checkout và Checkout Block | [Bố cục form](form-layout.md), [bố cục checkout](checkout-layout.md) |
| 2.0.7 | [x] | Checkout thu gọn, yêu cầu VAT tùy chọn, CSS frontend mặc định tắt. VAT trên Checkout Block cần WooCommerce 9.9 trở lên | [Checkout thu gọn và VAT](compact-checkout-vat.md) |
| 2.0.8 | [x] | Đăng ký trường địa chỉ WPForms Lite tại `init` để tránh nạp bản dịch quá sớm | [Changelog](../CHANGELOG.md) |
| 2.0.9 | [x] | Sửa cách thiết lập và kiểm tra việc chuyển locale tiếng Việt → tiếng Anh trong bộ kiểm thử quản trị | [Changelog](../CHANGELOG.md) |

## 3. Chuẩn bị cho đợt tiếp theo

- [ ] Đối chiếu `git status` và `git log` với mốc bàn giao. Đọc [README](../README.md), [kiến trúc](architecture.md) và báo cáo kiểm thử của phần sẽ làm.
- [ ] Dùng WordPress và database thử nghiệm với dữ liệu giả. Xem cách dựng môi trường PHP/REST/trình duyệt trong [hướng dẫn kiểm thử](../tests/README.md).
- [ ] Ghi phiên bản dependency thực tế và chạy các bài kiểm thử liên quan trước khi sửa code. Ghi nhận riêng lỗi đã xuất hiện từ lần chạy đầu.
- [ ] Khi có thay đổi code, cập nhật phiên bản plugin và changelog theo [AGENTS.md](../AGENTS.md). Đính kèm kết quả kiểm thử của đợt thay đổi vào tài liệu liên quan.

## 4. WPForms Lite và phạm vi còn mở

- [x] Có trường gốc **Địa chỉ Việt Nam** từ 2.0.2, hỗ trợ WPForms Lite 2.0.3.1 trở lên. Mỗi trường là một nhóm tỉnh/phường độc lập, dùng chung AddressComponent, REST v1 và AddressService.
- [x] Máy chủ xác thực cặp mã tỉnh/phường. Thông báo dùng tên dễ đọc, dữ liệu xử lý giữ mã chuẩn. Báo cáo có 22 ca tích hợp và kiểm tra trên builder, gửi form non-AJAX, notification và mobile. [Phạm vi và kiểm thử WPForms](wpforms.md).
- [ ] Chứng nhận AJAX submit và form chèn động/popup theo từng tình huống sử dụng.
- [ ] Chứng nhận WPForms Pro khi có nhu cầu và môi trường kiểm thử, gồm conditional logic, conversational, repeater, lưu entry và export.

## 5. Chức năng khác chưa implement

Các mục dưới đây là hướng mở rộng khi có nhu cầu thực tế.

### 5.1. Form integrations — mở rộng tùy chọn

- [ ] **Elementor Forms Adapter**: review official APIs, capability/version gate, field model, validation/storage/display và lifecycle.
- [ ] **Gravity Forms Adapter**: review official APIs và triển khai theo foundation dùng chung.
- [ ] Với mỗi adapter: native extension API, explicit grouping, server validation, canonical codes và kiểm thử coexistence/offline.
- [ ] Chỉ quảng cáo adapter sau khi implementation và acceptance tests PASS.

### 5.2. Shipping provider mapping — mở rộng tùy chọn

- [ ] Thiết kế module mapping riêng; canonical code của plugin không bị thay bằng code riêng của hãng vận chuyển.
- [ ] Chọn provider cụ thể khi có yêu cầu; review official API/schema và quy tắc version/provenance của mapping.
- [ ] Xử lý unmapped/ambiguous/obsolete codes bằng kết quả rõ ràng; không tự đoán.
- [ ] Test billing/shipping, checkout và đơn cũ; không ghi đè snapshot ngoài phạm vi được chọn.
- [ ] Không gắn core vào một shipping company hoặc cấu hình riêng của một website.

### 5.3. Stable developer API — chưa chốt

- [ ] Thiết kế/document public PHP facade và các extension points muốn cam kết lâu dài.
- [ ] Phân biệt public API với internal services; chốt signatures, errors và compatibility policy.
- [ ] Nếu thực sự cần provider switcher/public sync SDK: thiết kế và test riêng, không expose tùy tiện URL từ input.

Hiện `Plugin::instance()->address_service()`, `repository()` và `rest_controller()` vẫn là **provisional internal accessors**, chưa phải SDK ổn định.

## 6. Migration/normalization: phần còn thiếu

Đọc [legacy-migration.md](legacy-migration.md) trước khi sửa. Các giới hạn sau là thiết kế có chủ đích, không phải lỗi để bỏ qua kiểm tra an toàn.

### 6.1. Rollback execution/UI — đã có journal foundation, chưa có chức năng rollback

- [ ] Thiết kế preview rollback từ before/expected-after journal.
- [ ] Chỉ cho rollback khi dữ liệu hiện tại vẫn khớp after-values; không ghi đè thay đổi mới của người dùng.
- [ ] Bảo toàn sự khác biệt giữa metadata không tồn tại và metadata có giá trị rỗng.
- [ ] Dùng Woo CRUD, capability/nonce, lease và verification tương ứng.
- [ ] Có xử lý riêng PREPARED/FAILED_SAVE/partial failure; không suy ra record chưa thay đổi chỉ từ status.
- [ ] UI xác nhận rõ ràng, báo cáo kết quả và tests rollback/replay/stale/audit failure.

### 6.2. Manual resolution — chưa có

- [ ] UI cho admin chọn Province/Ward khi record ambiguous/unresolved.
- [ ] Preview lại và validate cặp code bằng local dataset trước apply.
- [ ] Audit quyết định thủ công; không biến candidate thấp thành auto-apply.

### 6.3. Historical/legacy mappings — chưa có nguồn đã xác minh

- [ ] Thu thập mapping có nguồn, version và lịch sử thay đổi đáng tin cậy.
- [ ] Phân biệt đổi tên, đổi mã, sáp nhập và thay đổi ranh giới; có thể có quan hệ một-nhiều/nhiều-một.
- [ ] Chỉ thêm strategy `LEGACY_MAPPING` sau khi có dữ liệu xác minh và bộ test.
- [ ] Mapping state keys/shipping zones từ extension khác phải có bước review riêng; hiện chưa tự động chuyển.

### 6.4. Các mở rộng migration khác — tùy nhu cầu

- [ ] CSV/export báo cáo migration với capability, escaping và giới hạn dữ liệu cá nhân phù hợp.
- [ ] Queue/background workers nếu cần migration lớn; giữ idempotency, stale checks, lease và resume/recovery.
- [ ] Nghiên cứu phối hợp với external customer/order writers nếu cần bảo đảm mạnh hơn optimistic concurrency hiện tại.
- [ ] Fuzzy matching chỉ xem xét như đề xuất có review, nếu cần; chưa có scorer và không được tự động apply confidence thấp.
- [ ] Khi thay đổi ngữ nghĩa matching/plan: tăng revision `PlanCodec::VERSION` để vô hiệu preview cũ.

## 7. Dataset/provider: phần chưa giải quyết đầy đủ

- [ ] Bổ sung nguồn **trusted/versioned/authenticated manifest** nếu có nguồn phù hợp.
- [ ] Xác minh completeness/freshness/rollback của upstream bằng bằng chứng từ nguồn; không hard-code tổng số đơn vị hành chính để thay thế manifest.
- [ ] Nếu upstream hỗ trợ: cân nhắc metadata-only update check. Hiện Check for Updates phải tải và validate payload đầy đủ.
- [ ] Cập nhật bundled snapshot khi chuẩn bị release từ nguồn được kiểm chứng, qua `tools/build-dataset.php` và validator; giữ dataset version độc lập plugin version.
- [ ] Kiểm thử dữ liệu version mới xuyên suốt repository → REST → frontend → Woo/forms, bao gồm obsolete codes.

**Giới hạn hiện tại:** provider remote không công bố manifest/count/version đã xác thực; package version cập nhật dùng thời điểm quan sát UTC tại local. Payload HTTP 200 có cấu trúc hợp lệ nhưng thiếu hẳn một Province chưa thể được chứng minh là thiếu từ response đơn lẻ. Remote single-Ward lookup cũng chưa có contract; không scan/tải mọi Province để giả lập.

## 8. Đã có chức năng nhưng cần mở rộng kiểm thử

Không đánh dấu các mục này là “chưa code module”. Implementation chính đã có; phần chưa hoàn thành là phạm vi chứng nhận/test.

### 8.1. Fluent Forms

- [ ] Chứng nhận Pro/conversational/repeater khi có nhu cầu và API phù hợp.
- [ ] Test popup/dynamic insertion ngoài lifecycle native với integration cụ thể; không thêm global polling/observer để đoán mọi popup.
- [ ] Tự động hóa export file → import UI round trip; hiện đã test native duplication/import service và render form import.
- [ ] Kiểm tra CSV download thực tế, formatted names và native `.value` export columns ở các version hỗ trợ.
- [ ] Mở rộng test rename/duplicate từng field và việc cập nhật reference; hiện đổi tên Province cần sửa reference thủ công.

### 8.2. Contact Form 7

- [ ] Mở rộng matrix với Flamingo, CAPTCHA/spam/acceptance/mail-failure và các add-on/dịch vụ cụ thể nếu muốn công bố hỗ trợ.
- [ ] Test host-inserted/popup forms trong môi trường integration thực tế; giữ scoped init và native lifecycle.

### 8.3. WooCommerce

- [ ] Chạy đầy đủ browser matrix với **legacy order storage**; Phase 12 chạy PHP cả HPOS/legacy nhưng full browser chạy HPOS.
- [ ] Chứng nhận gateway/express wallet thực tế khi có yêu cầu. Hiện COD/BACS và express-button coexistence không tương đương payment-network certification.
- [ ] Test external checkout replacements/field editors và shipping extensions theo từng module cụ thể.
- [ ] Phân biệt warning upstream Woo cũ với lỗi mới của plugin; không sửa vendor hay tắt debug để làm test PASS.

### 8.4. Hạ tầng/runtime

- [ ] Full multisite matrix: network activation, site mới, per-site dataset/options, scheduling và lifecycle.
- [ ] Stress với persistent external object cache, eviction và concurrent requests/workers.
- [ ] Chạy lại supported WordPress/PHP/Woo/form-plugin matrix tại thời điểm tiếp tục; kiểm tra cả dependency absent/unsupported.
- [ ] Kiểm tra concurrency/lease recovery và dataset sync trên hạ tầng giống môi trường phát hành.

## 9. Checklist xác minh gói cài và các bản vá

Ưu tiên đóng gói và kiểm thử các tính năng đã ghi trong changelog. Các adapter tùy chọn và phần migration mở rộng tiếp tục theo nhu cầu riêng.

- [ ] Rà yêu cầu cài đặt, phiên bản dependency dùng để kiểm thử, bản dịch, khả năng truy cập và các luồng quản trị thuộc phạm vi 2.0.7.
- [ ] Rà phân quyền, nonce, xác thực đầu vào và dữ liệu cá nhân trong log. Đối chiếu hành vi giữ dữ liệu khi ngừng kích hoạt hoặc gỡ plugin với [ghi chú nâng cấp](../README.md#nâng-cấp).
- [x] Đóng gói 117 file cài đặt, gồm entrypoint, code, assets, bản dịch, dataset và manifest. Đã đối chiếu phiên bản trong ZIP và checksum dataset.
- [x] Cài mới từ ZIP, ngừng kích hoạt rồi kích hoạt lại trên WordPress thử nghiệm. Bốn route REST v1 tra cứu được dữ liệu local với 0 yêu cầu HTTP ra ngoài.
- [x] Nâng cấp từ 2.0.4 lên 2.0.7 trên bản cài riêng. Header, `VNAP_VERSION` và `vnap_version` đều là `2.0.7`. Địa chỉ khách hàng, đơn cũ, vùng và phí vận chuyển, cài đặt và dataset thử nghiệm giữ nguyên.
- [x] Cài lại ZIP 2.0.7 trên `localhost:8080`. Đối chiếu ba giá trị phiên bản, SHA-256 từng file và dữ liệu trước/sau. Bốn endpoint REST đều trả HTTP 200.
- [x] Chạy lại 18 đối chiếu REST v1 và 25 ca kiểm thử PHP cho CSS, checkout thu gọn và VAT ở Classic/Block.
- [x] Chạy lại Classic, Checkout Block và gửi form có trường địa chỉ bằng Chromium. Đã đối chiếu đơn trong database QA, nội dung mail được chặn, console trình duyệt và log `WP_DEBUG`.
- [x] Đối chiếu mã nguồn trên `origin/main`, push tag `v2.0.9` và xác minh release công khai cùng ZIP đính kèm.

### Kết quả ngày 30/11/2026

- `vn-address-pro-2.0.7.zip` có SHA-256 `3e19c991f6a5cd23ddad2494a3b216a0c26181c564cd9d04e5912266a9c06d4f`.
- WordPress thử nghiệm dùng bản 7.1.4 và PHP 8.3.36. Site nâng cấp dùng WooCommerce 11.2.1 với một đơn thử lưu theo cơ chế legacy. `localhost:8080` dùng WordPress 7.1.3, PHP 8.3.36 và WooCommerce 11.2.1. Kiểm tra trên 8080 ghi nhận 34 tỉnh/thành và 3.321 phường/xã/đặc khu; tại thời điểm thử không có bản ghi địa chỉ đơn hoặc vùng giao hàng để đối chiếu tại site này.
- Lần cài lại đầu tiên trên 8080 gặp lỗi quyền ghi. Đã sao lưu và chuyển quyền sở hữu riêng thư mục VN Address Pro về `www-data`, rồi cài lại thành công. Cảnh báo WordPress về nạp bản dịch `vn-address-pro` quá sớm xuất hiện cả trước và sau khi cài. Bộ test QA WooCommerce cũng ghi nhận cảnh báo khi đọc mã vùng giao hàng cũ `HCM` trong dữ liệu giả.

### Kết quả kiểm thử trình duyệt ngày 30/11/2026

Kiểm thử đúng gói ZIP 2.0.7 trên hai site Docker riêng, dùng WordPress 7.1.4, PHP 8.3.36 và Chromium qua Playwright 1.64.0. Dữ liệu khách hàng, đơn hàng và thông báo đều là dữ liệu giả.

| Luồng | Kết quả | Đối chiếu |
| --- | --- | --- |
| WooCommerce Classic 11.2.1 | 20 ca đạt | Đơn COD khách vãng lai #19 đến trang cảm ơn. Địa chỉ theo định dạng WooCommerce có tên phường dễ đọc. Database lưu mã tỉnh/phường thanh toán `79/26882` và giao hàng `1/4`. Đặt lại thành công sau lỗi thanh toán giả lập. |
| WooCommerce Checkout Block 11.2.1 | 29 ca đạt | Bốn đơn Store API #22, #24, #25, #26 được ghi nhận, gồm khách vãng lai, tạo tài khoản sau khi thử lại thanh toán, khách quay lại và đơn hàng ảo. Đã đối chiếu mã địa chỉ và xác nhận đơn hàng ảo chỉ lưu mã thanh toán. |
| Contact Form 7 6.2.5 | 23 ca đạt | Gửi AJAX thành công sau khi sửa email thử không hợp lệ. Mail và Mail (2) chứa tên địa chỉ dễ đọc và mã chuẩn; cả hai được chặn trong QA. Form xóa lựa chọn cũ sau khi gửi thành công. |

Browser không có lỗi console ngoài lỗi thanh toán giả lập đã được kiểm tra riêng. Lượt kiểm thử checkout không gọi provider địa chỉ bên ngoài. PHP không ghi log `WP_DEBUG` trong các lượt chạy trên trình duyệt QA. Các đơn và lần gửi form thuộc site QA; `localhost:8080` được dùng cho đợt kiểm chứng cài gói trước đó.

### Kết quả bản vá 2.0.8 ngày 30/11/2026

- [x] Tái hiện cảnh báo trên 8080 với WPForms Lite 2.0.4. Stack trace trỏ đến `AddressField::init()` gọi dịch nhãn khi adapter tạo field tại `plugins_loaded`. Bản vá chuyển việc tạo field sang `init` ưu tiên 5, sau đăng ký text domain và trước khi WPForms nạp các trường mặc định.
- [x] Thêm kiểm thử bootstrap. Bắt được lỗi trên 2.0.7. Bản 2.0.8 đạt 22 ca tích hợp WPForms Lite, kiểm tra khi thiếu WPForms, 18 đối chiếu REST v1, tra cứu offline, kiểm thử vòng đời và kiểm tra cú pháp PHP.
- [x] Dùng Chromium trên QA để xác nhận trình dựng WPForms có trường Địa chỉ Việt Nam, gửi form non-AJAX thành công, mã tỉnh/phường được xử lý đúng và thông báo có tên dễ đọc. Email được chặn trong QA.
- [x] Cài `vn-address-pro-2.0.8.zip` trên 8080 và đối chiếu cả 117 file. Header, `VNAP_VERSION` và `vnap_version` đều là `2.0.8`. Số lần cảnh báo của text domain `vn-address-pro` trong phép thử bootstrap giảm từ 1 xuống 0. Trên locale `vi`, nhãn Tổng quan dịch đúng và trường WPForms đã đăng ký.
- [x] Bốn endpoint REST v1 ở 8080 đều trả HTTP 200. Dataset, địa chỉ khách hàng và cấu hình đã đối chiếu trước/sau đều khớp. Gói ZIP có SHA-256 `5c0851bd081a4945b93b25c1f8bf9119ce9590163645fb1aa421aaef2db47bac`.

### Kết quả bản vá kiểm thử 2.0.9 ngày 30/11/2026

- [x] Tái hiện lỗi trong `Admin/PresentationTest.php`. Ca cũ nạp catalog `vi` trong khi locale request vẫn là `en_US`. Vì request đã ở `en_US`, `switch_to_locale( 'en_US' )` trả về `false` và nhãn vẫn là **Tổng quan**.
- [x] Thiết lập locale tiếng Việt cho riêng request kiểm thử, xác nhận WordPress chuyển sang `en_US` và trả về nhãn **General**, rồi khôi phục locale ban đầu. Đã đối chiếu nhãn trước/sau trong cùng tiến trình trên hai site QA.
- [x] `PresentationTest.php` đạt 14/14 trên cả hai site dùng WordPress 7.1.4 và PHP 8.3.36. Một site bắt đầu ở `en_US` với catalog đi kèm plugin, một site bắt đầu ở `vi` có gói ngôn ngữ WordPress. `SimplifiedSettingsTest.php` đạt 26/26 trên site có WooCommerce. Bộ kiểm thử Foundation và 22 ca WPForms Lite cũng đạt.
- [x] Cập nhật header và changelog lên 2.0.9 theo quy ước repo. Đợt thay đổi 2.0.9 sửa mã kiểm thử quản trị.

### Xác minh gói cài 2.0.9 trên localhost:8080

- [x] Đóng gói `vn-address-pro-2.0.9.zip` với 117 file, kiểm tra header và checksum bộ dữ liệu. SHA-256 của ZIP là `a0c5f40e489ca3f7053202fc516aa7300a8c3980cb481ac4e5adbd55c34b0e4e`.
- [x] Sao lưu thư mục plugin, nâng cấp 2.0.8 → 2.0.9 trên WordPress 7.1.3, PHP 8.3.36 và WooCommerce 11.2.1. Plugin hoạt động, cả 117 file khớp với ZIP, header, `VNAP_VERSION` và `vnap_version` đều là `2.0.9`.
- [x] Gọi HTTP trực tiếp đến bốn endpoint REST v1. `/health`, `/provinces`, `/wards?province_code=79` và `/province/79` đều trả HTTP 200. `/health` vẫn báo phiên bản hợp đồng `1.0.0`, mô hình hai cấp.
- [x] Đối chiếu dataset, dữ liệu địa chỉ khách hàng và cấu hình đã lưu trước/sau. Dataset vẫn ở phiên bản `20261021034454` với 34 tỉnh/thành phố và 3.321 phường/xã/đặc khu. Phép kiểm tra bootstrap ghi nhận 0 cảnh báo nạp bản dịch sớm của `vn-address-pro`.
- [x] Cập nhật [README](../README.md) với giới thiệu, yêu cầu, cài đặt, WooCommerce, biểu mẫu, shortcode/PHP, REST v1 và quy trình xử lý dữ liệu cũ.

### Phát hành v2.0.9 trên GitHub ngày 30/11/2026

- [x] Chạy kiểm thử từ đúng gói đã cài trên 8080. `PresentationTest.php` đạt 14/14 ở cả `en_US` và `vi`, phần thiết lập quản trị đạt 26/26, WPForms Lite đạt 22/22, bộ Foundation và kiểm tra cú pháp PHP/JavaScript đều đạt.
- [x] Đối chiếu dữ liệu local qua 4 endpoint với 0 lượt HTTP ra nguồn ngoài. Bộ 18 ca hợp đồng REST v1 đạt trên QA `en_US`, cùng locale với fixture. Trên QA `vi`, thông báo WordPress khi thiếu tham số hiển thị bằng tiếng Việt với cùng HTTP 400 và mã lỗi.
- [x] Tag `v2.0.9` trỏ tới commit `3c865d9` đã có trên `origin/main`. Nội dung 117 file trong ZIP được đối chiếu với commit, khác biệt chỉ ở kiểu xuống dòng của ba file văn bản. [Commit phát hành](https://github.com/tuannguyen1509/vn-address-pro/commit/3c865d932d9e71f5eabc310f155e92c1688ad23a).
- [x] GitHub Release công khai có gói `vn-address-pro-2.0.9.zip` dung lượng 234.287 byte. ZIP tải lại từ GitHub có SHA-256 `a0c5f40e489ca3f7053202fc516aa7300a8c3980cb481ac4e5adbd55c34b0e4e`, trùng với gói đã kiểm thử. [Release v2.0.9](https://github.com/tuannguyen1509/vn-address-pro/releases/tag/v2.0.9) · [Tải ZIP](https://github.com/tuannguyen1509/vn-address-pro/releases/download/v2.0.9/vn-address-pro-2.0.9.zip).

## 10. Những contract phải giữ khi tiếp tục

- [x] Core độc lập theme; Woo và form plugins là integration tùy chọn.
- [x] Address model hai cấp **Province → Ward**, không đưa District trở lại core hiện tại.
- [x] REST namespace `vn-address/v1`: `GET /provinces`, `/wards`, `/province/{code}`, `/health`.
- [x] Giữ parameters, schemas, error mapping, search/sort và legacy public signatures của v1.
- [x] Không sửa fixture chỉ để làm regression PASS: `tests/Contract/fixtures/rest-v1.json`.
- [x] `/health` có tên/version legacy có chủ đích; không “dọn tên cũ” bằng cách phá contract.
- [x] Canonical codes là giá trị lưu/submit; display names resolve phía server, không tin browser labels.
- [x] Healthy local dataset → không gọi remote provider; không preload toàn bộ Ward lên frontend.
- [x] Shared AddressService/client/lifecycle; không duplicate validation/provider/cache cho mỗi adapter.
- [x] Account edit không sửa đơn cũ; order edit không sửa địa chỉ customer; migration phải explicit preview/apply.
- [x] Giữ phiên bản REST v1, schema database và dataset độc lập với phiên bản plugin.
- [x] Namespace `Tunlamweb\VNAddressPro`, prefix `vnap_`, CSS `.vnap-`, JS `VNAddressPro`, text domain `vn-address-pro`.
- [x] Không hard-code website/domain/theme/store/shipping/payment/form cụ thể trong core.

REST fixture SHA-256 ở mốc Phase 12:

```text
436c9637f0444bacc719beab0057bdcbe8a5dc49af0ce4ea8a979b792bce5e62
```

## 11. Bản đồ source để tìm đúng chỗ sửa

| Mục tiêu | Source/tài liệu bắt đầu đọc |
| --- | --- |
| Bootstrap/version/requirements | `vn-address-api.php`, `src/Plugin.php`, `src/Support/` |
| REST contract | `src/Rest/`, `docs/rest-v1-contract.md`, `tests/Contract/` |
| Address service/normalization v1 | `src/Address/` |
| Local/remote lookup | `src/Repository/`, `src/Contracts/`, `src/Providers/`, `src/Cache/`, `src/Http/` |
| Dataset install/sync/admin | `src/Data/`, `src/Database/`, `src/Sync/`, `src/Admin/`, `data/`, `tools/build-dataset.php` |
| Shared frontend | `src/Frontend/`, `assets/js/address-data-client.js`, `assets/js/vn-address.js` |
| Form integrations | `src/Integrations/Forms/`, các adapter `ContactForm7/`, `FluentForms/` và `WPForms/` |
| Woo Classic/Block/account/admin | `src/Integrations/WooCommerce/` và các submodules |
| Migration/rollback foundation | `src/Migration/`, `docs/legacy-migration.md`, `docs/address-normalization.md` |
| Test setup/lệnh chạy | `tests/README.md`, các `docs/phase*-validation.md` |

## 12. Mốc phát hành

Dùng tag `v2.0.9` và SHA-256 ghi ở mục 9 để đối chiếu gói cài khi cần. [Release v2.0.9](https://github.com/tuannguyen1509/vn-address-pro/releases/tag/v2.0.9).

## 13. Cách cập nhật ghi chú về sau

- Khi xong một mục, đánh dấu checkbox và ghi commit hoặc báo cáo kiểm thử tương ứng.
- Giữ mục xác minh mở cho đến khi có kết quả trên môi trường phù hợp.
- Khi phạm vi hỗ trợ thay đổi, cập nhật phần “Đọc nhanh” và tài liệu module. Giữ nguyên báo cáo của các đợt kiểm thử trước.
- Khi phát hành, ghi phiên bản, gói đã xác minh và đường dẫn release trong ghi chú bàn giao.
