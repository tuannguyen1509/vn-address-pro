# VN Address Pro

**VN Address Pro** là plugin WordPress quản lý và cung cấp địa chỉ Việt Nam theo hai cấp **Tỉnh/Thành phố → Phường/Xã/Đặc khu**. Plugin phục vụ cửa hàng WooCommerce, biểu mẫu liên hệ và ứng dụng cần tra cứu địa chỉ qua REST API. Bộ địa chỉ chạy độc lập với theme và hoạt động được trên website chỉ cài WordPress.

**Phiên bản hiện tại** 2.0.9 · **Tác giả** Tunlamweb. [Hướng dẫn sử dụng](docs/huong-dan-su-dung.md) · [Lịch sử thay đổi](CHANGELOG.md) · [Trang tác giả](https://tunlamweb.com)

## Tính năng chính

| Tính năng | Cách sử dụng |
| --- | --- |
| **Địa chỉ hai cấp** | Người dùng chọn tỉnh/thành phố, sau đó chọn phường/xã/đặc khu thuộc tỉnh đó. Số nhà và tên đường là phần nhập riêng. |
| **Tra cứu từ dữ liệu cục bộ** | Kích hoạt plugin để nạp bộ dữ liệu đi kèm vào WordPress. Tra cứu thông thường hoạt động khi bộ dữ liệu cục bộ sẵn sàng, kể cả khi nguồn API ngoài mất kết nối. [Dữ liệu cục bộ](docs/local-dataset.md) |
| **WooCommerce** | Thêm bộ chọn địa chỉ vào Classic Checkout, Checkout Block, địa chỉ trong My Account và màn hình sửa đơn trong quản trị. [Tích hợp WooCommerce](docs/woocommerce.md) |
| **Biểu mẫu** | Thêm trường địa chỉ Việt Nam vào Contact Form 7, Fluent Forms hoặc WPForms Lite. [Tích hợp biểu mẫu](docs/form-integrations.md) |
| **Shortcode và REST API** | Nhúng bộ chọn vào trang WordPress hoặc dùng namespace `vn-address/v1` để tra cứu từ ứng dụng của bạn. [Bộ chọn địa chỉ](docs/frontend-component.md) · [REST v1](docs/rest-v1-contract.md) |
| **Quản lý dữ liệu** | Kiểm tra và xem thống kê thay đổi trước khi cập nhật, đồng bộ thủ công hoặc theo lịch, kiểm tra tính toàn vẹn và sửa dữ liệu cục bộ khi cần. [Đồng bộ dữ liệu](docs/dataset-sync.md) · [Thống kê thay đổi](docs/dataset-change-summary.md) |

Các tích hợp xác thực cặp mã tỉnh/phường ở máy chủ. Mã hành chính phục vụ lưu trữ và xử lý, còn tên địa chỉ được hiển thị trong đơn hàng và thông báo. Địa chỉ khách hàng và đơn hàng đã lưu được giữ nguyên khi nâng cấp plugin hoặc đồng bộ danh sách địa chỉ.

## Yêu cầu

- WordPress **6.3+** và PHP **8.1+**.
- MySQL hoặc MariaDB dùng **InnoDB** cho hai bảng địa chỉ và bảng options của WordPress, để quá trình nhập dữ liệu có thể hoàn tác cùng metadata.
- Các plugin WooCommerce và biểu mẫu chỉ cần khi sử dụng tích hợp tương ứng. Xem yêu cầu của từng tích hợp ở các mục bên dưới.
- Internet dùng cho kiểm tra, cập nhật hoặc tra cứu dự phòng từ nguồn API ngoài. Gói dữ liệu đi kèm hỗ trợ kích hoạt và tra cứu cục bộ offline.
- PHP `mbstring` giúp tìm kiếm Unicode xử lý chữ hoa/thường đầy đủ. Khi thiếu, REST API dùng `stripos()` để tìm kiếm.

## Cài đặt và thiết lập

1. Vào **Plugin → Cài mới → Tải plugin lên**, chọn ZIP của VN Address Pro, rồi kích hoạt. Khi cài thủ công qua filesystem, chép cả thư mục plugin vào `wp-content/plugins/` và giữ file chính `vn-address-api.php`. Gói cài đã có mã PHP, tài nguyên giao diện, bản dịch và dữ liệu đi kèm.
2. Vào **Cài đặt → VN Address → Tổng quan** để xem trạng thái bộ dữ liệu và số lượng tỉnh/phường.
3. Trong **Thiết lập**, bật hoặc tắt từng tích hợp cần dùng. Với biểu mẫu, thêm trường địa chỉ vào từng form bằng trình dựng gốc của plugin biểu mẫu.
4. Trong **Nâng cao**, xem trạng thái hệ thống và các công cụ cập nhật, kiểm tra dữ liệu hoặc rà soát dữ liệu cũ. Lịch đồng bộ mặc định tắt. Khi cần, có thể chọn hằng ngày, hằng tuần hoặc hằng tháng.

Xem thao tác từng màn hình trong [hướng dẫn sử dụng](docs/huong-dan-su-dung.md).

## Nâng cấp

- Dùng ZIP để thay thế bản đang cài, giữ **đúng thư mục plugin và file `vn-address-api.php`** để WordPress nhận diện bản nâng cấp. Với site đã cài dưới tên thư mục khác, giữ nguyên tên đang dùng.
- Phiên bản plugin lấy từ header qua `VNAP_VERSION` và được lưu trong option `vnap_version`. Phiên bản REST v1, schema cơ sở dữ liệu và bộ dữ liệu có chu kỳ cập nhật riêng.
- Khi ngừng kích hoạt hoặc gỡ plugin, các bảng dữ liệu và metadata vẫn được giữ lại. Trong multisite, từng site có marker riêng và bộ dữ liệu được khởi tạo khi site đó chạy `init`.

## WooCommerce

Tích hợp địa chỉ hỗ trợ **WooCommerce 8.2+**. Classic dùng shortcode `[woocommerce_checkout]`, còn Checkout Block nạp bộ chọn phường qua hệ thống đăng ký block của WooCommerce. Cả hai hỗ trợ địa chỉ thanh toán và giao hàng độc lập, xác thực khi đặt đơn và lưu mã tỉnh/phường qua WooCommerce CRUD.

- Với địa chỉ Việt Nam, tỉnh mang mã state dạng `VN-{code}` và tên phường được lưu dưới dạng có thể đọc trong địa chỉ WooCommerce. Địa chỉ quốc tế dùng các trường và quy tắc gốc của WooCommerce. [Mã tỉnh WooCommerce](docs/woocommerce-state-codes.md)
- Màn hình sửa đơn hoạt động với cả HPOS và kho lưu đơn kiểu cũ. Đổi địa chỉ tài khoản giữ nguyên bản ghi trong đơn trước đó. Sửa địa chỉ đơn áp dụng vào đơn đang sửa. [My Account](docs/woocommerce-my-account.md) · [Quản trị đơn hàng](docs/woocommerce-order-admin.md)
- **Checkout thu gọn** và **yêu cầu thông tin VAT** mặc định bật, với công tắc riêng cho từng tính năng. VAT trên Checkout Block cần **WooCommerce 9.9+**. Trường VAT lưu yêu cầu xuất hóa đơn trên đơn hàng. [Checkout thu gọn và VAT](docs/compact-checkout-vat.md)
- **CSS frontend của plugin** mặc định tắt. Có thể bật trong **Thiết lập → Giao diện và thanh toán** để dùng bố cục đi kèm. Bộ chọn địa chỉ và trường VAT hoạt động độc lập với công tắc CSS. [Bố cục checkout](docs/checkout-layout.md) · [Bố cục biểu mẫu](docs/form-layout.md)

Nếu vùng giao hàng hoặc thuế đang dùng mã tỉnh từ một plugin khác, kiểm tra lại quy tắc trước khi áp dụng mã tỉnh mới. Công cụ cấu hình vận chuyển cho phép xem trước và áp dụng từng mục đã chọn. [Checkout Block](docs/woocommerce-blocks.md) · [Store API](docs/store-api-integration.md) · [Rà cấu hình vận chuyển](docs/shipping-configuration.md)

## Biểu mẫu

| Tích hợp | Yêu cầu và cách thêm trường |
| --- | --- |
| **Contact Form 7** | **5.8.1+**. Dùng form-tag `vnap_province`, `vnap_ward` và `vnap_address`. Gắn trường phường với tên trường tỉnh trong cùng form qua tùy chọn `province:`. [Hướng dẫn Contact Form 7](docs/contact-form-7.md) |
| **Fluent Forms** | **6.2.0+** và WordPress **6.4+**. Chọn hai trường tỉnh/phường trong trình dựng, dùng trường văn bản gốc cho số nhà và tên đường. Tên địa chỉ dùng được trong entry và SmartCodes. [Hướng dẫn Fluent Forms](docs/fluent-forms.md) |
| **WPForms Lite** | **2.0.3.1+**. Dùng trường **Địa chỉ Việt Nam** để thêm một nhóm tỉnh/phường. Thêm nhiều trường nếu form cần các nhóm độc lập. Phạm vi kiểm thử là biểu mẫu Lite tiêu chuẩn với gửi non-AJAX. [Hướng dẫn WPForms Lite](docs/wpforms.md) |

Các form dùng trình xử lý gửi và thông báo gốc của từng plugin biểu mẫu. Tên tỉnh/phường trong thông báo được phân giải từ mã đã xác thực. Xem phạm vi kiểm thử và các trường hợp giới hạn trong [tài liệu tích hợp](docs/form-integrations.md).

## Shortcode và PHP

Shortcode dưới đây hiển thị bộ chọn địa chỉ khi được thêm vào trang hoặc bài viết.

```text
[vn_address_fields]
```

Trong template PHP, đặt tham số `show_address` để hiển thị thêm ô số nhà và tên đường.

```php
echo vnap_render_address_fields( array( 'show_address' => true ) );
```

Bộ chọn hỗ trợ tìm kiếm không dấu, giá trị chọn sẵn và nhiều nhóm độc lập trên cùng trang. Danh sách phường được tải theo tỉnh qua REST API trên chính website. Khi nhúng vào form tự viết, phần nhận form chịu trách nhiệm xử lý gửi, lưu dữ liệu và xác thực lại cặp mã ở máy chủ. [Tham số shortcode, PHP và sự kiện JavaScript](docs/frontend-component.md)

## REST API v1

Lấy URL gốc trong WordPress bằng `rest_url( 'vn-address/v1/' )`. Bốn endpoint dưới đây dùng phương thức GET và truy cập công khai.

| Endpoint tương đối | Kết quả |
| --- | --- |
| `/provinces?search=Hà` | Danh sách tỉnh/thành phố. Tham số `search` là tùy chọn. |
| `/wards?province_code=79&search=Phường` | Danh sách phường/xã/đặc khu thuộc mã tỉnh được yêu cầu. |
| `/province/79` | Chi tiết một tỉnh/thành phố và danh sách phường trực thuộc. |
| `/health` | Thông tin nhận diện dịch vụ, phiên bản hợp đồng API và mô hình địa chỉ. |

Tìm kiếm REST v1 khớp chuỗi con có phân biệt dấu. `/health` giữ `service: VN Address API 2025+` và `version: 1.0.0` theo hợp đồng API hiện hữu. Phiên bản plugin được đọc từ header riêng. [Cấu trúc JSON, tham số và mã lỗi](docs/rest-v1-contract.md)

## Rà soát dữ liệu cũ

Trong **Cài đặt → VN Address → Nâng cao**, có luồng **Quét → Xem trước → Áp dụng mục đã chọn** cho khách hàng, đơn hàng hoặc cấu hình vận chuyển. Cập nhật danh sách tỉnh/phường và nâng cấp plugin giữ nguyên các địa chỉ đã lưu. Việc chuyển mã được thực hiện khi quản trị viên chủ động xác nhận trong công cụ tương ứng.

Công cụ địa chỉ cũ phân tích kết quả theo độ tin cậy. Công cụ vận chuyển rà mã tỉnh trong vùng giao hàng và địa chỉ cửa hàng, giữ mức phí, phương thức và thứ tự vùng. Kết quả ghép tên cần được đối chiếu theo phạm vi địa lý trước khi áp dụng. [Địa chỉ cũ và phạm vi chuyển đổi](docs/legacy-migration.md) · [Cấu hình vận chuyển](docs/shipping-configuration.md)

## Kiến trúc và bảo trì

- REST controller và các tích hợp dùng chung `AddressService` và repository ưu tiên hai bảng địa chỉ theo `$wpdb->prefix`. Khi dữ liệu local không khả dụng, hệ thống dùng adapter dự phòng cùng cache và bản dữ liệu hợp lệ gần nhất. Mã không tồn tại trong dữ liệu local đang hoạt động trả về lỗi tra cứu theo hợp đồng v1. [Kiến trúc](docs/architecture.md) · [Schema database](docs/database-schema.md) · [Cơ chế cache](docs/cache-reliability.md)
- Bootstrap dùng autoloader nội bộ, tương thích với các lời gọi qua lớp `VN_Address_API_2025`. Hook `vnap_loaded` chạy một lần khi core sẵn sàng, các route được đăng ký tại `rest_api_init`. Text domain và marker phiên bản được xử lý trên `init`. [Kiến trúc bootstrap](docs/architecture.md)
- Kiểm thử phiên bản, WordPress, WooCommerce, trình duyệt và REST được ghi theo môi trường thực tế. [Hướng dẫn kiểm thử](tests/README.md) · [Checklist bàn giao](docs/development-checklist.md) · [Changelog](CHANGELOG.md)
