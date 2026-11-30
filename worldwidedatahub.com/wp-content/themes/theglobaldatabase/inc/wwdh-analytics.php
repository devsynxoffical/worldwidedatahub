<?php
/**
 * GA4 conversion events (SEO plan section 11: measure organic leads and sales).
 *
 * Sends standard GA4 events through the gtag already loaded in header.php
 * (G-CJ4X3TPFBN). Every call is guarded with `typeof gtag`, so nothing breaks
 * if the tag is blocked.
 *
 *  purchase       order-received page, once per order (order meta guard);
 *                 transaction_id lets GA4 de-duplicate if another tag also
 *                 reports the same order
 *  begin_checkout checkout page
 *  add_to_cart    the page load after a product is added to the cart
 *  generate_lead  sample-request thank-you page (popup forms redirect there)
 *                 and the [wwdh_lead_form] success state (?lead=ok)
 *  contact        clicks on WhatsApp, phone and email links
 *
 * In GA4 admin, mark generate_lead (and contact if wanted) as key events;
 * purchase is a key event by default.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wwdh_ga4_event( $name, $params ) {
	return 'if(typeof gtag==="function"){gtag("event",' . wp_json_encode( $name ) . ',' . wp_json_encode( $params, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ');}';
}

function wwdh_ga4_item( $product, $qty = 1, $price = null ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return null;
	}
	return array(
		'item_id'   => $product->get_sku() ? $product->get_sku() : (string) $product->get_id(),
		'item_name' => wp_strip_all_tags( $product->get_name() ),
		'price'     => (float) ( null === $price ? $product->get_price() : $price ),
		'quantity'  => (int) $qty,
	);
}

/* purchase: once per order */
add_action( 'woocommerce_thankyou', function ( $order_id ) {
	$order = $order_id ? wc_get_order( $order_id ) : false;
	if ( ! $order || $order->get_meta( '_wwdh_ga4_purchase_sent' ) ) {
		return;
	}
	if ( $order->has_status( array( 'failed', 'cancelled' ) ) ) {
		return;
	}
	$items = array();
	foreach ( $order->get_items() as $item ) {
		$qty = max( 1, (int) $item->get_quantity() );
		$row = wwdh_ga4_item( $item->get_product(), $qty, (float) $order->get_item_subtotal( $item, false, true ) );
		if ( $row ) {
			$items[] = $row;
		}
	}
	echo '<script>' . wwdh_ga4_event( 'purchase', array(
		'transaction_id' => (string) $order->get_order_number(),
		'value'          => (float) $order->get_total(),
		'currency'       => $order->get_currency(),
		'items'          => $items,
	) ) . '</script>' . "\n";
	$order->update_meta_data( '_wwdh_ga4_purchase_sent', time() );
	$order->save();
}, 20 );

/* add_to_cart: remember the add, report it on the next page load */
add_action( 'woocommerce_add_to_cart', function ( $key, $product_id, $qty, $variation_id ) {
	if ( function_exists( 'WC' ) && WC()->session ) {
		WC()->session->set( 'wwdh_ga4_atc', array( 'id' => (int) ( $variation_id ? $variation_id : $product_id ), 'qty' => (int) $qty ) );
	}
}, 10, 4 );

add_action( 'wp_footer', function () {
	$js = array();

	/* add_to_cart */
	if ( function_exists( 'WC' ) && WC()->session ) {
		$atc = WC()->session->get( 'wwdh_ga4_atc' );
		if ( is_array( $atc ) && ! empty( $atc['id'] ) ) {
			$p   = wc_get_product( $atc['id'] );
			$row = wwdh_ga4_item( $p, max( 1, (int) $atc['qty'] ) );
			if ( $row ) {
				$js[] = wwdh_ga4_event( 'add_to_cart', array( 'currency' => get_woocommerce_currency(), 'value' => $row['price'] * $row['quantity'], 'items' => array( $row ) ) );
			}
			WC()->session->set( 'wwdh_ga4_atc', null );
		}
	}

	/* begin_checkout (not on the order-received page) */
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) && function_exists( 'WC' ) && WC()->cart ) {
		$items = array();
		foreach ( WC()->cart->get_cart() as $line ) {
			$row = wwdh_ga4_item( $line['data'], $line['quantity'] );
			if ( $row ) {
				$items[] = $row;
			}
		}
		$js[] = wwdh_ga4_event( 'begin_checkout', array( 'currency' => get_woocommerce_currency(), 'value' => (float) WC()->cart->get_total( 'edit' ), 'items' => $items ) );
	}

	/* generate_lead: sample-request thank-you page, or lead form success */
	$lead = '';
	if ( is_page( 'thank-you' ) ) {
		$lead = 'sample_request';
	} elseif ( isset( $_GET['lead'] ) && 'ok' === $_GET['lead'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$lead = 'lead_form';
	}
	if ( $lead ) {
		/* sessionStorage guard so a page refresh does not count the lead twice */
		$js[] = 'try{var k="wwdh_lead_"+location.pathname+location.search;if(!sessionStorage.getItem(k)){sessionStorage.setItem(k,"1");' . wwdh_ga4_event( 'generate_lead', array( 'lead_source' => $lead, 'currency' => get_woocommerce_currency(), 'value' => 0 ) ) . '}}catch(e){' . wwdh_ga4_event( 'generate_lead', array( 'lead_source' => $lead ) ) . '}';
	}

	/* contact: WhatsApp, phone and email link clicks (delegated, one listener) */
	$js[] = 'document.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("a[href]");if(!a)return;var h=a.getAttribute("href")||"",m="";'
		. 'if(/wa\.me|api\.whatsapp\.com|whatsapp:/i.test(h))m="whatsapp";else if(/^tel:/i.test(h))m="phone";else if(/^mailto:/i.test(h))m="email";'
		. 'if(m&&typeof gtag==="function"){gtag("event","contact",{method:m,link_url:h.split("?")[0],page_location:location.href});}},{passive:true});';

	echo '<script>' . implode( "\n", $js ) . '</script>' . "\n";
}, 50 );
