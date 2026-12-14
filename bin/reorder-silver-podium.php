<?php
/**
 * Sắp xếp lại nhóm mẫu nền bục bạc: cùng họa tiết/màu đứng cạnh nhau.
 * Chỉ hoán đổi ngày đăng giữa các mẫu trong nhóm (các ngày giữ nguyên tập hợp),
 * nên thứ tự các nhóm nền khác không đổi. Chạy lại an toàn.
 *
 * Run: docker compose run --rm -T wpcli eval-file lukasports-bin/reorder-silver-podium.php
 */
$prefix = 'bo-dong-phuc-daletic-';
$order  = array(
	// Vân đá
	'thach-van-kim-nham', 'thach-van-luc-thach', 'thach-van-hac-thach',
	// Xanh lục / vàng
	'luc-bao-ngoc-tham', 'bach-kim-hoang-luc', 'bach-kim-loi-kim',
	// Navy – đen – xanh dương – cam
	'su-vuong-da-loi', 'hoa-long-da-kim', 'su-vuong-kim-giap', 'su-vuong-lam-ngoc', 'su-vuong-hoang-hon',
	// Xanh ngọc – xanh trời
	'thanh-ngoc-song-nhac', 'thanh-ngoc-luc-bich', 'thanh-ngoc-kim-cuong', 'thanh-ngoc-thien-phong',
	// Đỏ
	'bach-kim-ngan-giap', 'bach-kim-huyet-lam', 'hoa-long-dong-son', 'hoa-long-long-an',
	// Tím
	'tu-quang-diep-sac', 'tu-quang-menh-tinh', 'tu-quang-ngoc-tim', 'tu-quang-van-hong', 'tu-quang-ho-tim',
);
$posts = array();
foreach ( $order as $s ) {
	$p = get_page_by_path( $prefix . $s, OBJECT, 'product' );
	if ( ! $p ) {
		WP_CLI::error( "Missing: $s" );
	}
	$posts[] = $p;
}
$dates = wp_list_pluck( $posts, 'post_date' );
rsort( $dates ); // mới nhất trước
foreach ( $posts as $i => $p ) {
	$gmt = get_gmt_from_date( $dates[ $i ] );
	wp_update_post( array( 'ID' => $p->ID, 'post_date' => $dates[ $i ], 'post_date_gmt' => $gmt, 'edit_date' => true ) );
}
WP_CLI::success( 'Reordered ' . count( $posts ) . ' products.' );
