<?php
/**
 * Plugin Name: Kobi Bell Legal Calculators (Israel)
 * Plugin URI: https://kobibell.com/machshevonim-lehatmaa.html
 * Description: מחשבונים משפטיים לפי הדין בישראל: מס רכישה, מס שבח, מועדי הגשה, ירושה, פיצויי פיטורים ועוד. קוד קצר לכל עמוד או פוסט. המחשבונים נטענים מהאתר kobibell.com.
 * Version: 1.0.0
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * Author: Kobi Bell Law Firm
 * Author URI: https://kobibell.com/
 * License: GPL-2.0-or-later
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function kblc_tools() {
	return array(
		'bdikat-dgalim-adumim-bechozim' => 'סורק דגלים אדומים לחוזה לפני חתימה',
		'bdikat-hitnagdut-latzavaa-od-efshar' => 'בדיקת מועד: עוד אפשר להתנגד לצוואה?',
		'bdikat-ptor-mas-shevach' => 'בדיקת פטור ממס שבח',
		'bdikat-zimun-leshimua' => 'בדיקת זימון לשימוע',
		'machshevon-agrat-beit-mishpat' => 'מחשבון אגרת בית משפט',
		'machshevon-bitul-dira-mikablan' => 'מחשבון ביטול דירה מקבלן',
		'machshevon-dmei-havraa' => 'מחשבון דמי הבראה',
		'machshevon-gmar-cheshbon' => 'מחשבון גמר חשבון: כמה מגיע לי בסיום העבודה',
		'machshevon-halanat-sachar' => 'מחשבון הלנת שכר',
		'machshevon-hatzmada-lamadad' => 'מחשבון הצמדה למדד',
		'machshevon-heitel-hashbacha' => 'מחשבון היטל השבחה',
		'machshevon-hitnagdut-letochnit' => 'מחשבון מועד להתנגדות לתוכנית בנייה',
		'machshevon-hityashnut-tviaa' => 'מחשבון התיישנות: עד מתי אפשר לתבוע',
		'machshevon-hodaa-mukdemet' => 'מחשבון הודעה מוקדמת',
		'machshevon-ichur-mesira' => 'מחשבון פיצוי על איחור במסירה',
		'machshevon-izun-mashabim' => 'מחשבון איזון משאבים',
		'machshevon-ma-magia-lamefutar' => 'מה מגיע לעובד שפוטר',
		'machshevon-mas-rechisha' => 'מחשבון מס רכישה',
		'machshevon-mas-shevach' => 'מחשבון מס שבח',
		'machshevon-moadim' => 'מחשבון מועדים להגשה',
		'machshevon-pidyon-chufsha' => 'מחשבון פדיון חופשה',
		'machshevon-pitzuei-piturim' => 'מחשבון פיצויי פיטורים',
		'machshevon-rashut-erur-avoda' => 'מחשבון מועד לרשות ערעור בבית הדין לעבודה',
		'machshevon-shaot-nosafot' => 'מחשבון שעות נוספות',
		'machshevon-yamim' => 'מחשבון ימים בין תאריכים',
		'machshevon-yemei-chufsha' => 'מחשבון ימי חופשה',
		'machshevon-yerusha' => 'מחשבון ירושה על פי דין',
		'machshevon-yishuv-sichsuch' => 'מחשבון מועדים ביישוב סכסוך',
		'michtav-drisha-lemaasik-gmar-cheshbon' => 'מחולל מכתב דרישה למעסיק: תלושי שכר וגמר חשבון',
		'michtav-hafarat-schirut' => 'מחולל מכתב התראה על הפרת הסכם שכירות',
		'michtav-hatraa-lekablan' => 'מחולל מכתב התראה לקבלן על ליקויים ואיחור',
	);
}

function kblc_shortcode( $atts ) {
	$a     = shortcode_atts( array( 'name' => '', 'height' => '760' ), $atts, 'kobibell_calculator' );
	$tools = kblc_tools();
	$slug  = sanitize_key( $a['name'] );
	if ( ! isset( $tools[ $slug ] ) && isset( $tools[ 'machshevon-' . $slug ] ) ) { $slug = 'machshevon-' . $slug; }
	if ( ! isset( $tools[ $slug ] ) ) { return ''; }
	$height = min( 2000, max( 300, absint( $a['height'] ) ) );
	$out    = '<iframe src="' . esc_url( 'https://kobibell.com/embed-' . $slug . '.html' ) . '" title="' . esc_attr( $tools[ $slug ] ) . '" width="100%" height="' . $height . '" style="border:0;max-width:720px" loading="lazy"></iframe>';
	if ( get_option( 'kblc_credit', '1' ) === '1' ) {
		$out .= '<p style="font-size:13px;margin:4px 0 0"><a href="' . esc_url( 'https://kobibell.com/' . $slug . '.html' ) . '">קובי בל חברת עורכי דין</a></p>';
	}
	return $out;
}
add_shortcode( 'kobibell_calculator', 'kblc_shortcode' );

add_action( 'admin_init', function () {
	register_setting( 'kblc', 'kblc_credit', array( 'type' => 'string', 'default' => '1', 'sanitize_callback' => function ( $v ) { return $v === '1' ? '1' : '0'; } ) );
} );
add_action( 'admin_menu', function () {
	add_options_page( 'מחשבונים משפטיים', 'מחשבונים משפטיים', 'manage_options', 'kblc', 'kblc_page' );
} );

function kblc_page() {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	echo '<div class="wrap" dir="rtl"><h1>מחשבונים משפטיים לפי הדין בישראל</h1><p>מעתיקים קוד קצר ומדביקים אותו בעמוד או בפוסט. התוצאה היא הערכה כללית ואינה ייעוץ משפטי. המחשבון נטען מהאתר kobibell.com, ולכן כתובת ה־IP של הגולש מגיעה לאתר הזה.</p><form method="post" action="options.php">';
	settings_fields( 'kblc' );
	echo '<input type="hidden" name="kblc_credit" value="0"><label><input type="checkbox" name="kblc_credit" value="1" ' . checked( get_option( 'kblc_credit', '1' ), '1', false ) . '> להציג קישור קרדיט מתחת למחשבון</label>';
	submit_button( 'שמירה' );
	echo '</form><table class="widefat striped"><thead><tr><th>מחשבון</th><th>קוד קצר</th></tr></thead><tbody>';
	foreach ( kblc_tools() as $slug => $title ) {
		echo '<tr><td>' . esc_html( $title ) . '</td><td><code dir="ltr">[kobibell_calculator name="' . esc_html( $slug ) . '"]</code></td></tr>';
	}
	echo '</tbody></table></div>';
}

register_uninstall_hook( __FILE__, 'kblc_uninstall' );
function kblc_uninstall() { delete_option( 'kblc_credit' ); }
