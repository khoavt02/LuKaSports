<?php
/**
 * DALETIC.VN in-house designs (Oct 2026): creates the products once
 * (skipped when the slug already exists) in "Áo Bóng Đá Thiết Kế Theo
 * Yêu Cầu" and the "DALETIC.VN 2026" collection (or the collection named
 * in a design's 6th element, e.g. "Sắc Việt"), with S–4XL sizes.
 * Photos come from bin/product-photos/{slug}.jpg via
 * apply-product-photos.php, which this script runs at the end.
 *
 * Run via: docker compose run --rm wpcli eval-file lukasports-bin/add-daletic-designs.php
 */

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}

$designs = array(
	array( 'ao-thiet-ke-daletic-reu-san-ho', 'Áo Thiết Kế DALETIC Sơn Lâm Rêu Cam', array( 'Xanh Rêu', 'Cam' ), 'Nền xanh rêu đậm phối họa tiết san hô cam nổi bật.', false, 'son-thuy' ),
	array( 'ao-thiet-ke-daletic-song-trang', 'Áo Thiết Kế DALETIC Bạch Lãng Xanh Trắng', array( 'Trắng', 'Xanh Da Trời' ), 'Nền trắng vân sóng xám, tay áo xanh da trời.', false, 'thien-phong' ),
	array( 'ao-thiet-ke-daletic-ngoc-bich', 'Áo Thiết Kế DALETIC Bích Ngọc Xanh Ngọc', array( 'Xanh Ngọc', 'Trắng' ), 'Họa tiết loang xanh ngọc chạy chéo trên nền trắng.', false, 'son-thuy' ),
	array( 'ao-thiet-ke-daletic-rang-cua-do', 'Áo Thiết Kế DALETIC Xích Phong Đỏ Trắng', array( 'Trắng', 'Đỏ' ), 'Nền trắng, vai và tay áo họa tiết răng cưa đỏ.', false, 'sac-viet' ),
	array( 'ao-thiet-ke-daletic-hoa-van-vang', 'Áo Thiết Kế DALETIC Kim Văn Vàng Trắng', array( 'Trắng', 'Vàng' ), 'Hoa văn hình học vàng trên nền trắng, tay áo vàng.', false, 'hoa-toc' ),
	array( 'ao-thiet-ke-daletic-tia-chop-cam', 'Áo Thiết Kế DALETIC Hỏa Tốc Cam Chanh', array( 'Cam', 'Xanh Lá' ), 'Tia chớp trắng trên nền cam, chuyển dần sang vàng chanh ở gấu áo.', false, 'hoa-toc' ),
	array( 'ao-thiet-ke-daletic-song-xanh', 'Áo Thiết Kế DALETIC Hải Lam Xanh Dương', array( 'Xanh Dương', 'Xanh Da Trời' ), 'Vân sóng xanh dương đậm, hai bên sườn xanh da trời.', false, 'hai-lam' ),
	array( 'ao-thiet-ke-daletic-ngoi-sao-xanh', 'Áo Thiết Kế DALETIC Tinh Hải Xanh Sao', array( 'Xanh Dương', 'Trắng' ), 'Nền xanh dương sọc mảnh, ngôi sao xanh nhạt ở thân dưới.', false, 'hai-lam' ),
	array( 'bo-dong-phuc-daletic-soc-xanh-troi', 'Bộ Đồng Phục DALETIC Thanh Vân Sọc Xanh Trời', array( 'Xanh Da Trời', 'Trắng' ), 'Trọn bộ áo, quần và tất sọc ngang xanh trời – trắng, in tên và số cầu thủ.', true , 'thien-phong' ),
	array( 'bo-dong-phuc-daletic-do-sac-viet', 'Bộ Đồng Phục DALETIC Đỏ Sắc Việt', array( 'Đỏ', 'Trắng' ), 'Trọn bộ áo đỏ họa tiết thoi, hai bên viền răng cưa trắng, cờ đỏ sao vàng ở ngực; quần đỏ và tất trắng, in tên và số cầu thủ.', true, 'sac-viet' ),
	array( 'bo-dong-phuc-daletic-trang-soc-do', 'Bộ Đồng Phục DALETIC Trắng Sọc Đỏ', array( 'Trắng', 'Đỏ' ), 'Trọn bộ áo trắng sọc dọc đỏ, tay áo đỏ họa tiết xương cá, cờ đỏ sao vàng ở ngực; quần đỏ và tất trắng, in tên và số cầu thủ.', true, 'sac-viet' ),
	array( 'bo-dong-phuc-daletic-trang-do-vuon-cao', 'Bộ Đồng Phục DALETIC Trắng Đỏ Vươn Cao', array( 'Trắng', 'Đỏ' ), 'Trọn bộ áo trắng họa tiết lục giác, thân dưới chuyển đỏ với các mũi tên vươn lên, cờ đỏ sao vàng ở ngực; quần đỏ và tất trắng, in tên và số cầu thủ.', true, 'sac-viet' ),
	array( 'bo-dong-phuc-daletic-do-trang-xung-kich', 'Bộ Đồng Phục DALETIC Đỏ Trắng Xung Kích', array( 'Trắng', 'Đỏ' ), 'Trọn bộ áo trắng chuyển dần sang đỏ ở thân dưới, họa tiết zigzag đỏ trên vai và tay, cờ đỏ sao vàng ở ngực; quần đỏ và tất trắng, in tên và số cầu thủ.', true, 'sac-viet' ),
	array( 'bo-dong-phuc-daletic-sai-canh-xanh-trang', 'Bộ Đồng Phục DALETIC Sải Cánh Xanh Trắng', array( 'Trắng', 'Xanh Da Trời', 'Đen' ), 'Trọn bộ áo trắng tay xanh da trời, họa tiết đen mạnh mẽ như đôi cánh dang rộng ở hai bên sườn, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'thien-phong' ),
	array( 'bo-dong-phuc-daletic-tang-may-xanh-trang', 'Bộ Đồng Phục DALETIC Tầng Mây Xanh Trắng', array( 'Trắng', 'Xanh Da Trời' ), 'Trọn bộ áo trắng tay xanh da trời, họa tiết bậc thang chéo xanh nhạt chạy dọc thân áo, cờ đỏ sao vàng ở ngực; quần và tất trắng, in tên và số cầu thủ.', true, 'thien-phong' ),
	array( 'bo-dong-phuc-daletic-pha-le-xanh-ngoc', 'Bộ Đồng Phục DALETIC Pha Lê Xanh Ngọc', array( 'Xanh Ngọc', 'Trắng' ), 'Trọn bộ áo xanh ngọc họa tiết tinh thể ở vai và ngực, thân dưới trắng vân mê cung, cờ đỏ sao vàng ở ngực; quần và tất trắng, in tên và số cầu thủ.', true, 'thien-phong' ),
	array( 'bo-dong-phuc-daletic-son-thuy-xanh-co-vit', 'Bộ Đồng Phục DALETIC Sơn Thủy Xanh Cổ Vịt', array( 'Xanh Ngọc', 'Trắng' ), 'Trọn bộ áo xanh cổ vịt đậm với nét cọ đen mạnh mẽ, vai trắng họa tiết đường chéo và đỉnh núi, cờ đỏ sao vàng ở ngực; quần cùng màu, tất trắng, in tên và số cầu thủ.', true, 'son-thuy' ),
	array( 'bo-dong-phuc-daletic-loi-van-xanh-co-vit', 'Bộ Đồng Phục DALETIC Lôi Văn Xanh Cổ Vịt', array( 'Trắng', 'Xanh Ngọc' ), 'Trọn bộ áo trắng họa tiết lôi văn xanh cổ vịt chạy dọc thân, tay áo xanh đậm, cờ đỏ sao vàng ở ngực; quần xanh cổ vịt và tất trắng, in tên và số cầu thủ.', true, 'son-thuy' ),
	array( 'bo-dong-phuc-daletic-suong-vu-xanh-ngoc', 'Bộ Đồng Phục DALETIC Sương Vũ Xanh Ngọc', array( 'Trắng', 'Xanh Ngọc' ), 'Trọn bộ áo trắng sọc chéo xanh ngọc điểm giọt màu li ti, tay áo họa tiết hình học, cờ đỏ sao vàng ở ngực; quần xanh cổ vịt và tất trắng, in tên và số cầu thủ.', true, 'son-thuy' ),
	array( 'bo-dong-phuc-daletic-tho-hoang-be-nau', 'Bộ Đồng Phục DALETIC Thổ Hoàng Be Nâu', array( 'Be', 'Đen' ), 'Trọn bộ áo tông be – nâu họa tiết chấm bán sắc và nét cào cam phong cách retro, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'dai-dia' ),
	array( 'bo-dong-phuc-daletic-tuyet-van-xanh-trang', 'Bộ Đồng Phục DALETIC Tuyết Vân Xanh Trắng', array( 'Trắng', 'Xanh Da Trời' ), 'Trọn bộ áo sọc dọc xanh trắng họa tiết mây loang, tay áo xanh da trời, cờ đỏ sao vàng ở ngực; quần và tất xanh nhạt, in tên và số cầu thủ.', true, 'thien-phong' ),
	array( 'bo-dong-phuc-daletic-trieu-lam-xanh-thep', 'Bộ Đồng Phục DALETIC Triều Lam Xanh Thép', array( 'Xanh Da Trời', 'Xám' ), 'Trọn bộ áo xanh thép vân sóng chìm, mảng loang xám ở ngực, cờ đỏ sao vàng ở ngực; quần xanh đậm và tất trắng, in tên và số cầu thủ.', true, 'hai-lam' ),
	array( 'bo-dong-phuc-daletic-thao-nguyen-xanh-reu-nhat', 'Bộ Đồng Phục DALETIC Thảo Nguyên Xanh Rêu Nhạt', array( 'Xanh Rêu', 'Trắng' ), 'Trọn bộ áo xanh rêu nhạt sọc dọc mảnh, họa tiết vòm cung chìm ở thân dưới, cờ đỏ sao vàng ở ngực; quần xanh rêu và tất trắng, in tên và số cầu thủ.', true, 'son-thuy' ),
	array( 'bo-dong-phuc-daletic-ho-van-xanh-chanh', 'Bộ Đồng Phục DALETIC Hổ Văn Xanh Chanh', array( 'Xanh Lá', 'Đen' ), 'Trọn bộ áo xanh chanh rực với nét vằn xanh đậm kiểu da hổ chạy ngang thân, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'hoa-toc' ),
	array( 'bo-dong-phuc-daletic-ngan-van-trang-navy', 'Bộ Đồng Phục DALETIC Ngân Văn Trắng Navy', array( 'Trắng', 'Xanh Navy' ), 'Trọn bộ áo trắng vân đường mảnh xám bạc, viền cổ, tay và sườn áo navy phối đỏ, cờ đỏ sao vàng ở ngực; quần navy và tất trắng, in tên và số cầu thủ.', true, 'hai-lam' ),
	array( 'bo-dong-phuc-daletic-bang-ha-xanh-troi', 'Bộ Đồng Phục DALETIC Băng Hà Xanh Trời', array( 'Xanh Da Trời', 'Xanh Navy' ), 'Trọn bộ áo xanh trời nhạt họa tiết nét chéo và vệt loang như băng, viền cổ và tay navy phối đỏ, cờ đỏ sao vàng ở ngực; quần xanh dương và tất trắng, in tên và số cầu thủ.', true, 'thien-phong' ),
	array( 'bo-dong-phuc-daletic-da-hoa-den-cam', 'Bộ Đồng Phục DALETIC Dạ Hỏa Đen Cam', array( 'Đen', 'Cam' ), 'Trọn bộ áo đen navy họa tiết chấm pixel cam như ngọn lửa trong đêm, tay áo cam, cổ trắng, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'hoa-toc' ),
	array( 'bo-dong-phuc-daletic-luc-bao-luc-giac', 'Bộ Đồng Phục DALETIC Lục Bảo Lục Giác', array( 'Xanh Lá', 'Trắng' ), 'Trọn bộ áo xanh lục đậm phần vai họa tiết lục giác, thân dưới trắng vân chevron, hai sườn họa tiết hình học, cờ đỏ sao vàng ở ngực; quần xanh lục và tất trắng, in tên và số cầu thủ.', true, 'luc-bao' ),
	array( 'bo-dong-phuc-daletic-luc-bao-soc-ban-lon', 'Bộ Đồng Phục DALETIC Lục Bảo Sọc Bản Lớn', array( 'Xanh Lá', 'Trắng' ), 'Trọn bộ áo sọc dọc bản lớn xanh lục đậm – trắng, họa tiết tam giác chìm, cờ đỏ sao vàng ở ngực; quần xanh lục và tất trắng, in tên và số cầu thủ.', true, 'luc-bao' ),
	array( 'bo-dong-phuc-daletic-luc-bao-vom-cung', 'Bộ Đồng Phục DALETIC Lục Bảo Vòm Cung', array( 'Trắng', 'Xanh Lá' ), 'Trọn bộ áo trắng vân chìm, hai mảng sườn xanh lục đậm uốn vòm cung, cờ đỏ sao vàng ở ngực; quần xanh lục và tất trắng, in tên và số cầu thủ.', true, 'luc-bao' ),
	array( 'bo-dong-phuc-daletic-luc-bao-soc-co-dien', 'Bộ Đồng Phục DALETIC Lục Bảo Sọc Cổ Điển', array( 'Be', 'Xanh Lá' ), 'Trọn bộ áo sọc dọc xanh lục đậm – kem phong cách cổ điển, chữ và số đỏ đô, cờ đỏ sao vàng ở ngực; quần xanh lục và tất trắng, in tên và số cầu thủ.', true, 'luc-bao' ),
	array( 'bo-dong-phuc-daletic-thanh-lam-van-nuoc', 'Bộ Đồng Phục DALETIC Thanh Lam Vân Nước', array( 'Trắng', 'Xanh Da Trời' ), 'Trọn bộ áo trắng họa tiết vân nước xanh nhạt chạy khắp thân, cổ và tay viền xanh, số navy, cờ đỏ sao vàng ở ngực; quần xanh dương và tất trắng, in tên và số cầu thủ.', true, 'thanh-lam' ),
	array( 'bo-dong-phuc-daletic-thanh-lam-tinh-the', 'Bộ Đồng Phục DALETIC Thanh Lam Tinh Thể', array( 'Xanh Ngọc', 'Trắng' ), 'Trọn bộ áo xanh ngọc họa tiết tinh thể ở vai, thân dưới trắng vân mê cung xám, viền cổ và tay hồng sen, số hồng, cờ đỏ sao vàng ở ngực; quần xanh ngọc và tất trắng.', true, 'thanh-lam' ),
	array( 'bo-dong-phuc-daletic-thanh-lam-phong-toc', 'Bộ Đồng Phục DALETIC Thanh Lam Phong Tốc', array( 'Trắng', 'Xanh Ngọc' ), 'Trọn bộ áo trắng dải chevron xanh ngọc chạy chéo ngực, hai sườn sọc ngang, tay xanh ngọc, số đen, cờ đỏ sao vàng ở ngực; quần xanh ngọc và tất trắng.', true, 'thanh-lam' ),
	array( 'bo-dong-phuc-daletic-thanh-lam-bach-ngoc', 'Bộ Đồng Phục DALETIC Thanh Lam Bạch Ngọc', array( 'Trắng', 'Xanh Ngọc', 'Đỏ' ), 'Trọn bộ áo trắng tay xanh ngọc, đường cong đỏ đô uốn từ cổ xuống sườn, số đỏ đô, cờ đỏ sao vàng ở ngực; quần và tất trắng, in tên và số cầu thủ.', true, 'thanh-lam' ),
	array( 'bo-dong-phuc-daletic-thanh-lam-luc-diep', 'Bộ Đồng Phục DALETIC Thanh Lam Lục Diệp', array( 'Xanh Lá', 'Trắng' ), 'Trọn bộ áo xanh lục nhạt sọc giữa xanh lục đậm, ba vạch trên tay áo, số xanh rêu, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'thanh-lam' ),
	array( 'bo-dong-phuc-daletic-thach-van-kim-nham', 'Bộ Đồng Phục DALETIC Thạch Văn Kim Nham', array( 'Xanh Navy', 'Vàng', 'Trắng' ), 'Trọn bộ áo navy vân đá nứt vàng kim, dải ngang trắng giữa ngực, viền cổ trắng; quần navy và tất trắng, in tên và số cầu thủ.', true, 'thach-van' ),
	array( 'bo-dong-phuc-daletic-thach-van-luc-thach', 'Bộ Đồng Phục DALETIC Thạch Văn Lục Thạch', array( 'Xanh Lá', 'Trắng' ), 'Trọn bộ áo xanh lá vân đá cẩm thạch, dải ngang trắng giữa ngực, viền cổ trắng; quần xanh rêu và tất trắng, in tên và số cầu thủ.', true, 'thach-van' ),
	array( 'bo-dong-phuc-daletic-thach-van-hac-thach', 'Bộ Đồng Phục DALETIC Thạch Văn Hắc Thạch', array( 'Đen', 'Trắng', 'Xám' ), 'Trọn bộ áo đen vân đá cẩm thạch xám, dải ngang trắng giữa ngực, viền cổ đen trắng; quần đen và tất trắng, in tên và số cầu thủ.', true, 'thach-van' ),
	array( 'bo-dong-phuc-daletic-luc-bao-ngoc-tham', 'Bộ Đồng Phục DALETIC Lục Bảo Ngọc Thẫm', array( 'Xanh Lá', 'Vàng', 'Trắng' ), 'Trọn bộ áo xanh lục đậm họa tiết gạch chéo, vai và hai sườn vàng, viền cổ vàng – trắng; quần đen và tất trắng, in tên và số cầu thủ.', true, 'luc-bao' ),
	array( 'bo-dong-phuc-daletic-su-vuong-lam-ngoc', 'Bộ Đồng Phục DALETIC Sư Vương Lam Ngọc', array( 'Xanh Dương', 'Trắng', 'Xanh Navy' ), 'Trọn bộ áo xanh dương chuyển trắng với hình đầu sư tử chìm và mảng răng nhọn navy ở gấu, viền cổ navy – trắng; quần navy và tất trắng, in tên và số cầu thủ.', true, 'su-vuong' ),
	array( 'bo-dong-phuc-daletic-su-vuong-kim-giap', 'Bộ Đồng Phục DALETIC Sư Vương Kim Giáp', array( 'Xanh Navy', 'Vàng', 'Trắng' ), 'Trọn bộ áo navy họa tiết chấm lưới, đường chỉ vàng kim ở vai và sườn, dải ngang trắng giữa ngực; quần navy và tất trắng, in tên và số cầu thủ.', true, 'su-vuong' ),
	array( 'bo-dong-phuc-daletic-su-vuong-da-loi', 'Bộ Đồng Phục DALETIC Sư Vương Dạ Lôi', array( 'Đen', 'Xanh Da Trời', 'Trắng' ), 'Trọn bộ áo đen navy với tia sét xanh da trời hai bên sườn, dải ngang trắng giữa ngực, viền cổ xanh; quần navy và tất trắng, in tên và số cầu thủ.', true, 'su-vuong' ),
	array( 'bo-dong-phuc-daletic-su-vuong-hoang-hon', 'Bộ Đồng Phục DALETIC Sư Vương Hoàng Hôn', array( 'Xanh Petrol', 'Cam', 'Trắng' ), 'Trọn bộ áo xanh petrol chuyển ánh trắng sang cam đất họa tiết đường gân hình học, viền cổ và vai cam; quần xanh petrol và tất trắng, in tên và số cầu thủ.', true, 'su-vuong' ),
	array( 'bo-dong-phuc-daletic-thanh-ngoc-thien-phong', 'Bộ Đồng Phục DALETIC Thanh Ngọc Thiên Phong', array( 'Xanh Da Trời', 'Trắng' ), 'Trọn bộ áo xanh trời nét cọ chéo trắng chấm bi, số navy, viền cổ và tay xanh – vàng, cờ đỏ sao vàng ở ngực; quần xanh dương và tất trắng, in tên và số cầu thủ.', true, 'thanh-ngoc' ),
	array( 'bo-dong-phuc-daletic-thanh-ngoc-kim-cuong', 'Bộ Đồng Phục DALETIC Thanh Ngọc Kim Cương', array( 'Xanh Ngọc', 'Trắng' ), 'Trọn bộ áo xanh ngọc phần vai chấm lưới, dải kim cương nhạt ở ngực, thân dưới trắng vân chìm, số vàng, cờ đỏ sao vàng ở ngực; quần xanh ngọc và tất trắng.', true, 'thanh-ngoc' ),
	array( 'bo-dong-phuc-daletic-thanh-ngoc-luc-bich', 'Bộ Đồng Phục DALETIC Thanh Ngọc Lục Bích', array( 'Xanh Ngọc', 'Trắng', 'Vàng' ), 'Trọn bộ áo xanh lục bích vân sọc chéo đậm dần, vai trắng viền vàng, hai sườn khối vàng – trắng, số trắng, cờ đỏ sao vàng ở ngực; quần xanh lục và tất trắng.', true, 'thanh-ngoc' ),
	array( 'bo-dong-phuc-daletic-thanh-ngoc-song-nhac', 'Bộ Đồng Phục DALETIC Thanh Ngọc Sóng Nhạc', array( 'Trắng', 'Xanh Ngọc' ), 'Trọn bộ áo trắng sóng xanh ngọc chuyển sắc ở thân dưới, họa tiết chấm bi và đường sóng nhạc, tay xanh ngọc, cờ đỏ sao vàng ở ngực; quần xanh ngọc và tất trắng, in tên và số cầu thủ.', true, 'thanh-ngoc' ),
	array( 'bo-dong-phuc-daletic-hoa-long-long-an', 'Bộ Đồng Phục DALETIC Hỏa Long Long Ẩn', array( 'Đỏ', 'Vàng' ), 'Trọn bộ áo đỏ đô họa tiết rồng ẩn chìm, tay áo màu kem họa tiết rồng, tia chớp kem ở gấu, số trắng, cờ đỏ sao vàng ở ngực; quần màu kem và tất trắng, in tên và số cầu thủ.', true, 'hoa-long' ),
	array( 'bo-dong-phuc-daletic-hoa-long-dong-son', 'Bộ Đồng Phục DALETIC Hỏa Long Đông Sơn', array( 'Đỏ', 'Vàng' ), 'Trọn bộ áo đỏ vệt lửa vàng, họa tiết mặt trống đồng Đông Sơn chìm ở ngực và lưng, số trắng, cờ đỏ sao vàng ở ngực; quần đỏ và tất trắng, in tên và số cầu thủ.', true, 'hoa-long' ),
	array( 'bo-dong-phuc-daletic-hoa-long-da-kim', 'Bộ Đồng Phục DALETIC Hỏa Long Dạ Kim', array( 'Đen', 'Xanh Navy', 'Vàng' ), 'Trọn bộ áo đen navy vệt cào và tia chớp vàng kim, viền cổ đỏ – trắng, số trắng, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'hoa-long' ),
	array( 'bo-dong-phuc-daletic-bach-kim-hoang-luc', 'Bộ Đồng Phục DALETIC Bạch Kim Hoàng Lục', array( 'Vàng', 'Xanh Lá' ), 'Trọn bộ áo vàng chanh vân chìm, dải chấm bi xanh lục chạy dọc thân, cổ và tay viền xanh lục – trắng, số xanh lục, cờ đỏ sao vàng ở ngực; quần xanh lục và tất trắng.', true, 'bach-kim' ),
	array( 'bo-dong-phuc-daletic-bach-kim-loi-kim', 'Bộ Đồng Phục DALETIC Bạch Kim Lôi Kim', array( 'Vàng', 'Đen' ), 'Trọn bộ áo vàng kim họa tiết tia chớp trắng, tay áo đen, viền cổ đỏ – trắng, số đen, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'bach-kim' ),
	array( 'bo-dong-phuc-daletic-bach-kim-huyet-lam', 'Bộ Đồng Phục DALETIC Bạch Kim Huyết Lam', array( 'Đỏ', 'Xanh Navy' ), 'Trọn bộ áo chuyển sắc đỏ hồng – navy, vai họa tiết tam giác, hai sườn vuốt cong, số trắng, cờ đỏ sao vàng ở ngực; quần navy và tất trắng, in tên và số cầu thủ.', true, 'bach-kim' ),
	array( 'bo-dong-phuc-daletic-bach-kim-ngan-giap', 'Bộ Đồng Phục DALETIC Bạch Kim Ngân Giáp', array( 'Trắng', 'Đen', 'Vàng' ), 'Trọn bộ áo trắng vai đen, đường cong vàng kim và vạch chevron ở thân, viền cổ đỏ, số đen, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'bach-kim' ),
	array( 'bo-dong-phuc-daletic-tu-quang-diep-sac', 'Bộ Đồng Phục DALETIC Tử Quang Diệp Sắc', array( 'Hồng', 'Tím', 'Xanh Ngọc' ), 'Trọn bộ áo họa tiết cánh lá hình học hồng, tím, xanh ngọc và cam trên nền navy, dải trắng ngang ngực, số trắng, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'tu-quang' ),
	array( 'bo-dong-phuc-daletic-tu-quang-ho-tim', 'Bộ Đồng Phục DALETIC Tử Quang Hổ Tím', array( 'Tím', 'Trắng' ), 'Trọn bộ áo tím họa tiết hổ gầm và nét cọ chấm bi, dải trắng ngang ngực, số trắng, cờ đỏ sao vàng ở ngực; quần tím và tất trắng, in tên và số cầu thủ.', true, 'tu-quang' ),
	array( 'bo-dong-phuc-daletic-tu-quang-van-hong', 'Bộ Đồng Phục DALETIC Tử Quang Vân Hồng', array( 'Tím', 'Hồng' ), 'Trọn bộ áo tím đậm vân rễ hồng sen và nét cào trắng chấm bi, dải trắng ngang ngực, số trắng, cờ đỏ sao vàng ở ngực; quần tím và tất trắng, in tên và số cầu thủ.', true, 'tu-quang' ),
	array( 'bo-dong-phuc-daletic-tu-quang-ngoc-tim', 'Bộ Đồng Phục DALETIC Tử Quang Ngọc Tím', array( 'Tím', 'Xanh Ngọc' ), 'Trọn bộ áo tím camo loang xanh ngọc và hồng chấm bi, dải trắng ngang ngực, số trắng, cờ đỏ sao vàng ở ngực; quần tím than và tất trắng, in tên và số cầu thủ.', true, 'tu-quang' ),
	array( 'bo-dong-phuc-daletic-tu-quang-menh-tinh', 'Bộ Đồng Phục DALETIC Tử Quang Mảnh Tinh', array( 'Hồng', 'Xanh Dương' ), 'Trọn bộ áo họa tiết mảnh hình học hồng, xanh dương và cam nổi bật, dải trắng ngang ngực, số trắng, cờ đỏ sao vàng ở ngực; quần xanh dương và tất trắng, in tên và số cầu thủ.', true, 'tu-quang' ),
	array( 'bo-dong-phuc-daletic-chien-giap-hoang-kim', 'Bộ Đồng Phục DALETIC Chiến Giáp Hoàng Kim', array( 'Vàng', 'Xanh Navy' ), 'Trọn bộ áo vàng chuyển navy với giáp tia chớp ở vai và vảy sóng ở thân dưới, số navy, cờ đỏ sao vàng ở ngực; quần navy và tất trắng, in tên và số cầu thủ.', true, 'chien-giap' ),
	array( 'bo-dong-phuc-daletic-chien-giap-thien-lam', 'Bộ Đồng Phục DALETIC Chiến Giáp Thiên Lam', array( 'Xanh Dương', 'Trắng' ), 'Trọn bộ áo xanh thiên lam họa tiết điểm ảnh và mũi tên, vai trắng vân hình học, vệt màu chạy ngang ngực, số trắng, cờ đỏ sao vàng ở ngực; quần xanh dương và tất trắng.', true, 'chien-giap' ),
	array( 'bo-dong-phuc-daletic-thuy-mac-da-quang', 'Bộ Đồng Phục DALETIC Thủy Mặc Dạ Quang', array( 'Đen', 'Xanh Dương', 'Xanh Lá' ), 'Trọn bộ áo đen loang nét cọ xanh dương và xanh chanh dạ quang, dải trắng ngang ngực, số trắng, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'thuy-mac' ),
	array( 'bo-dong-phuc-daletic-thuy-mac-lam-kim', 'Bộ Đồng Phục DALETIC Thủy Mặc Lam Kim', array( 'Xanh Dương', 'Đen', 'Vàng' ), 'Trọn bộ áo xanh dương loang mực đen điểm nét vàng kim, dải trắng ngang ngực, số trắng, cờ đỏ sao vàng ở ngực; quần đen và tất trắng, in tên và số cầu thủ.', true, 'thuy-mac' ),
	array( 'bo-dong-phuc-daletic-chien-giap-bach-lam', 'Bộ Đồng Phục DALETIC Chiến Giáp Bạch Lam', array( 'Trắng', 'Xanh Navy', 'Đỏ' ), 'Trọn bộ áo trắng vân sọc xanh, giáp hình học xanh – đỏ trên vai và hai sườn, số navy, cờ đỏ sao vàng ở ngực; quần navy và tất trắng, in tên và số cầu thủ.', true, 'chien-giap' ),
	array( 'bo-dong-phuc-daletic-chien-giap-ngoc-hac', 'Bộ Đồng Phục DALETIC Chiến Giáp Ngọc Hắc', array( 'Xanh Ngọc', 'Đen', 'Trắng' ), 'Trọn bộ áo xanh ngọc phối vai và sườn đen, mảng trắng chéo cùng khối giáp hình học, số đỏ, cờ đỏ sao vàng ở ngực; quần xanh ngọc và tất trắng, in tên và số cầu thủ.', true, 'chien-giap' ),
	array( 'bo-dong-phuc-daletic-xich-lam-kham-gom', 'Bộ Đồng Phục DALETIC Xích Lam Khảm Gốm', array( 'Xanh Navy', 'Đỏ' ), 'Trọn bộ áo navy họa tiết khảm gốm nhiều mảng đỏ đô xen kẽ theo dải dọc, cổ và tay trắng, chữ và số vàng, cờ đỏ sao vàng ở ngực; quần navy và tất trắng, in tên và số cầu thủ.', true, 'xich-lam' ),
	array( 'bo-dong-phuc-daletic-xich-lam-soc-doc', 'Bộ Đồng Phục DALETIC Xích Lam Sọc Dọc', array( 'Đỏ', 'Xanh Navy' ), 'Trọn bộ áo sọc dọc đỏ – xanh navy kinh điển, cổ và tay trắng, chữ và số vàng, cờ đỏ sao vàng ở ngực; quần navy và tất trắng, in tên và số cầu thủ.', true, 'xich-lam' ),
	array( 'bo-dong-phuc-daletic-xich-lam-soc-cheo', 'Bộ Đồng Phục DALETIC Xích Lam Sọc Chéo', array( 'Trắng', 'Xanh Navy', 'Đỏ' ), 'Trọn bộ áo sọc dọc trắng, navy và đỏ đô phủ nét chéo mảnh tạo hiệu ứng chuyển động, cờ đỏ sao vàng ở ngực; quần navy và tất trắng, in tên và số cầu thủ.', true, 'xich-lam' ),
	array( 'bo-dong-phuc-daletic-xich-lam-ban-sac', 'Bộ Đồng Phục DALETIC Xích Lam Bán Sắc', array( 'Trắng', 'Xanh Dương', 'Đỏ' ), 'Trọn bộ áo trắng họa tiết bán sắc xanh dương và đỏ đô như sóng điểm ảnh, cờ đỏ sao vàng ở ngực; quần navy và tất trắng, in tên và số cầu thủ.', true, 'xich-lam' ),
	array( 'bo-dong-phuc-daletic-vang-xanh', 'Bộ Đồng Phục DALETIC Kim Hoàng Vàng Xanh', array( 'Vàng', 'Xanh Da Trời' ), 'Trọn bộ áo vàng họa tiết zigzag cổ tim, quần xanh da trời và tất vàng – navy, in tên và số cầu thủ.', true , 'hoa-toc' ),
);

$sizes    = array( 'S', 'M', 'L', 'XL', 'XXL', '3XL', '4XL' );
$category = get_term_by( 'slug', 'ao-bong-da-thiet-ke', 'product_cat' );
if ( ! $category ) {
	WP_CLI::error( 'Category ao-bong-da-thiet-ke not found.' );
}

// Collections a design can belong to (6th element of a design; default 2026).
$collection_defs = array(
	'daletic-vn-2026' => array( 'DALETIC.VN 2026', 'Các mẫu áo do DALETIC tự thiết kế và sản xuất.' ),
	'thach-van'       => array( 'Thạch Văn', 'Dòng thiết kế vân đá cẩm thạch và đá nứt vàng kim trên nền navy, xanh lá, đen, kèm dải ngang trắng ở ngực.' ),
	'su-vuong'        => array( 'Sư Vương', 'Dòng thiết kế mạnh mẽ với sắc xanh, navy, đen và cam đất, họa tiết sư tử, tia sét và đường chỉ vàng.' ),
	'thanh-ngoc'      => array( 'Thanh Ngọc', 'Dòng thiết kế xanh ngọc và xanh trời tươi mát với nét cọ, kim cương và đường sóng.' ),
	'hoa-long'        => array( 'Hỏa Long', 'Dòng thiết kế đỏ đô – vàng kim với họa tiết rồng, trống đồng Đông Sơn và vệt lửa, đậm chất Việt.' ),
	'bach-kim'        => array( 'Bạch Kim', 'Dòng thiết kế sang trọng phối vàng kim, đen, trắng và đỏ, đồng bộ phong cách trưng bày bục bạc.' ),
	'tu-quang'        => array( 'Tử Quang', 'Dòng thiết kế sắc tím rực rỡ với họa tiết chấm bi, nét cọ và mảng hình học đầy cá tính.' ),
	'thuy-mac'        => array( 'Thủy Mặc', 'Dòng thiết kế nét cọ loang như mực trên nền xanh – đen, điểm màu dạ quang và kim.' ),
	'chien-giap'      => array( 'Chiến Giáp', 'Dòng thiết kế khối giáp hình học trên vai và hai sườn, phong cách công nghệ mạnh mẽ.' ),
	'thanh-lam'       => array( 'Thanh Lam', 'Dòng thiết kế xanh ngọc, xanh lục và trắng thanh nhã với vân nước, tinh thể và đường cong mềm.' ),
	'luc-bao'         => array( 'Lục Bảo', 'Dòng thiết kế xanh lục đậm phối trắng, họa tiết lục giác, sọc và đường cong tinh gọn.' ),
	'xich-lam'        => array( 'Xích Lam', 'Dòng thiết kế đỏ – xanh navy lấy cảm hứng từ sọc dọc kinh điển của bóng đá châu Âu, phối họa tiết hiện đại.' ),
	'dai-dia'         => array( 'Đại Địa', 'Dòng thiết kế tông đất be – nâu với họa tiết chấm bán sắc và nét cào, phong cách retro mạnh mẽ.' ),
	'hoa-toc'         => array( 'Hỏa Tốc', 'Dòng thiết kế rực rỡ cam, vàng, xanh chanh với đường nét bùng nổ, năng động trên sân.' ),
	'hai-lam'         => array( 'Hải Lam', 'Dòng thiết kế xanh dương và navy với họa tiết sóng, sao và vân tinh tế, mạnh mẽ như biển lớn.' ),
	'son-thuy'        => array( 'Sơn Thủy', 'Dòng thiết kế sắc xanh thẫm của rừng và biển — rêu, ngọc, cổ vịt — với nét cọ và họa tiết tự nhiên.' ),
	'thien-phong'     => array( 'Thiên Phong', 'Dòng thiết kế nền trắng phối xanh da trời và họa tiết đen mạnh mẽ, lấy cảm hứng từ đôi cánh dang rộng.' ),
	'sac-viet'        => array( 'Sắc Việt', 'Dòng thiết kế phối đỏ – trắng, mang lá cờ đỏ sao vàng lên áo đấu.' ),
);
$collection_ids = array();
foreach ( $collection_defs as $collection_slug => list( $collection_name, $collection_desc ) ) {
	$collection = term_exists( $collection_slug, 'product_collection' );
	if ( ! $collection ) {
		$collection = wp_insert_term( $collection_name, 'product_collection', array( 'slug' => $collection_slug, 'description' => $collection_desc ) );
	} else {
		wp_update_term( (int) ( is_array( $collection ) ? $collection['term_id'] : $collection ), 'product_collection', array( 'description' => $collection_desc ) );
	}
	$collection_ids[ $collection_slug ] = (int) ( is_array( $collection ) ? $collection['term_id'] : $collection );
}

/** Term id in an attribute taxonomy, created if missing. */
$term_id = function ( $taxonomy, $name ) {
	$term = term_exists( $name, $taxonomy );
	if ( ! $term ) {
		$term = wp_insert_term( $name, $taxonomy );
	}
	return (int) $term['term_id'];
};
$attribute = function ( $key, $values, $variation = false ) use ( $term_id ) {
	$attr = new WC_Product_Attribute();
	$attr->set_id( wc_attribute_taxonomy_id_by_name( $key ) );
	$attr->set_name( 'pa_' . $key );
	$attr->set_options( array_map( fn( $v ) => $term_id( 'pa_' . $key, $v ), (array) $values ) );
	$attr->set_visible( true );
	$attr->set_variation( $variation );
	return $attr;
};

$created = 0;
foreach ( $designs as $design ) {
	list( $slug, $name, $colors, $short ) = $design;
	$is_set = ! empty( $design[4] );

	$existing = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $existing ) {
		// Re-running refreshes the name and collections of existing designs.
		wp_update_post( array( 'ID' => $existing->ID, 'post_title' => $name ) );
		wp_set_object_terms( $existing->ID, array_unique( array( $collection_ids[ $design[5] ?? 'daletic-vn-2026' ], $collection_ids['daletic-vn-2026'] ) ), 'product_collection' );
		WP_CLI::log( "Updated: $slug" );
		continue;
	}

	$regular = 150000; // lowest fabric (Thun đẹp); each fabric's price lives in lukasports_fabric_tiers()
	$sale    = '';

	$product = new WC_Product_Variable();
	$product->set_name( $name );
	$product->set_slug( $slug );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_short_description( $short );
	$product->set_description(
		"<p>{$short} Thiết kế độc quyền của DALETIC, in chuyển nhiệt sắc nét, không bong tróc.</p>\n"
		. '<p>Có thể đổi màu, thêm logo đội, tên và số cầu thủ theo yêu cầu. Nhắn DALETIC để nhận mockup trước khi sản xuất.</p>'
	);
	$product->set_category_ids( array( $category->term_id ) );
	$product->set_attributes(
		array(
			$attribute( 'material', 'Polyester lạnh' ),
			$attribute( 'sport', 'Bóng đá' ),
			$attribute( 'season', '2025-2026' ),
			$attribute( 'gender', 'Unisex' ),
			$attribute( 'color', $colors ),
			$attribute( 'size', $sizes, true ),
		)
	);
	$product_id = $product->save();

	wp_set_object_terms( $product_id, array_unique( array( $collection_ids[ $design[5] ?? 'daletic-vn-2026' ], $collection_ids['daletic-vn-2026'] ) ), 'product_collection' );
	update_post_meta( $product_id, '_lukasports_benefits', implode( "\n", array( 'Thiết kế độc quyền DALETIC', 'In tên, số, logo đội theo yêu cầu', $is_set ? 'Trọn bộ áo, quần và tất' : 'Vải polyester lạnh thoáng khí' ) ) );
	update_post_meta( $product_id, '_lukasports_printing_available', '1' );

	foreach ( $sizes as $size ) {
		$variation = new WC_Product_Variation();
		$variation->set_parent_id( $product_id );
		$variation->set_regular_price( (string) $regular );
		$variation->set_sale_price( $sale );
		$variation->set_stock_status( 'instock' );
		$variation->set_attributes( array( 'pa_size' => get_term( $term_id( 'pa_size', $size ), 'pa_size' )->slug ) );
		$variation->save();
	}
	WC_Product_Variable::sync( $product_id );
	wc_delete_product_transients( $product_id );

	WP_CLI::log( "Created: $slug (#$product_id)" );
	++$created;
}

WP_CLI::success( "Created $created product(s)." );

require __DIR__ . '/apply-product-photos.php';
