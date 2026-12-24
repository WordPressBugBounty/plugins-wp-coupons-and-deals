<?php

// getting date format for PHP date function
if( ! function_exists( 'wpcd_getExpireDateFormatFun' ) ) {
    function wpcd_getExpireDateFormatFun( $expireDateFormat ) {
        if ( $expireDateFormat == 'mm/dd/yy' ) {
            $expireDateFormatFun = 'm/d/Y';
        } elseif ( $expireDateFormat == 'yy/mm/dd' ) {
            $expireDateFormatFun = 'Y/m/d';
        } else {
            $expireDateFormatFun = 'd-m-Y';
        }

        return $expireDateFormatFun;
    }
}

// parsing date and convert it to timestamp
if ( ! function_exists( 'wpcd_datetotime' ) ) {
    function wpcd_datetotime ( $date ) {
        $strtotime = strtotime( $date );
        if( empty( $strtotime ) ) {
            $date_arr = explode( '-', $date );
            if ( is_array( $date_arr ) && $date_arr[0] == $date ) {
                $date_arr = explode( '/', $date );
            }
            if ( is_array( $date_arr ) && $date_arr[0] == $date ) {
                $date_arr = explode( '.', $date );
            }
            if( ( is_array( $date_arr ) && $date_arr[0] == $date ) || ! $date_arr ) {
                return false;
            } else {
                $year;
                $a;
                $b;
                foreach( $date_arr as $val ) {
                    if ( empty( $a ) && mb_strlen( $val ) == 2 ) {
                        $a = $val;
                        continue;
                    }
                    if( empty( $b ) && mb_strlen( $val ) == 2 ) {
                        $b = $val;
                        continue;
                    }
                    if ( mb_strlen( $val ) >= 4 ) {
                        $year = $val;
                    }
                }
            }
            $date = $a . '-' . $b . '-' . $year;
            $strtotime = strtotime( $date );
            if( empty( $strtotime ) ) {
                $date = $b . '-' . $a . '-' . $year;
                $strtotime = strtotime( $date );
            }
        }
        return $strtotime;
    }
}
if( ! function_exists( 'wpcd_coupon_print_link' ) ) {
    function wpcd_coupon_print_link( $coupon_unic_attr ) {
        if( ! $coupon_unic_attr ) return '';

        $wpcd_frontend_style_url = WPCD_Assets::wpcd_frontend_css_url_get();

        echo '<div style="text-align:center"><a class="coupon-print-link" style="cursor: pointer" 
            onclick="wpcd_printCoupon( \'' . ( ctype_xdigit($coupon_unic_attr) ? $coupon_unic_attr : '' )  . '\', \'' . esc_url( $wpcd_frontend_style_url ) . '\' )">' .
            __( "Click To Print", "wp-coupons-and-deals" ) .
            '</a></div>';
    }
}

// generation uniq string
if( ! function_exists( 'wpcd_uniq_attr' ) ) {
    function wpcd_uniq_attr( $length = 10 ) {
        if ( function_exists( 'random_bytes' ) ) {
            $bytes = random_bytes( ceil( $length / 2 ) );
        } elseif ( function_exists( 'openssl_random_pseudo_bytes' ) ) {
            $bytes = openssl_random_pseudo_bytes( ceil( $length / 2 ) );
        } else {
            return false;
        }
        return substr( bin2hex( $bytes ), 0, $length );
    }
}

if( ! function_exists( 'infinity_scroll_in_archive' ) ) {

    /**
     * check option's activity infinite scroll in archive
     * @return bool
     */
    function infinity_scroll_in_archive() {
        $infinity_scroll_in_archive = get_option( 'wpcd_infinite-scroll-in-archive' );
        return ( !empty( $infinity_scroll_in_archive ) && $infinity_scroll_in_archive == 'on' );
    }
}

if ( ! function_exists( 'wpcd_allowed_title_tags' ) ) {

    /**
     * The only tags a coupon title is ever allowed to be wrapped in.
     *
     * Kept in one place so the block attribute and the "Coupon Title Tag"
     * setting cannot drift apart. These are exactly the values the two user
     * interfaces offer: the block inspector offers p and h1-h6, the settings
     * page offers h1-h6.
     *
     * @since 3.2.10
     *
     * @return string[] Lowercase tag names.
     */
    function wpcd_allowed_title_tags() {
        return array( 'p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' );
    }
}

if ( ! function_exists( 'wpcd_safe_title_tag' ) ) {

    /**
     * Reduce an arbitrary title tag value to a known safe tag name.
     *
     * The returned value is written into HTML tag name position, and escaping
     * does not protect that position: esc_attr() and esc_html() both pass
     * spaces, "=" and parentheses through untouched, so a stored value such as
     * p onmouseover=alert(1) would be emitted as a live event attribute. An
     * allow list is the only correct defence here, so anything not on the list
     * is thrown away rather than escaped.
     *
     * @since 3.2.10
     *
     * @param mixed  $tag      Value to check. Any type; non strings are rejected.
     * @param string $fallback Tag to use when $tag is not allowed. Must itself
     *                         be on the allow list or p is used.
     *
     * @return string A tag name from wpcd_allowed_title_tags().
     */
    function wpcd_safe_title_tag( $tag, $fallback = 'p' ) {
        $allowed = wpcd_allowed_title_tags();
        $tag     = is_string( $tag ) ? strtolower( trim( $tag ) ) : '';

        if ( in_array( $tag, $allowed, true ) ) {
            return $tag;
        }

        return in_array( $fallback, $allowed, true ) ? $fallback : 'p';
    }
}
