<?php
/**
 * Marcações: a primeira conversa marcada no próprio site.
 *
 * O visitante escolhe dia e hora entre os horários livres, recebe a confirmação
 * por email com o convite de calendário e uma ligação para cancelar. Os horários
 * ocupados vêm das marcações já feitas e, se configurado, do calendário do dono
 * (endereço secreto em formato iCal, só de leitura).
 *
 * @package AtlasTheme
 * @since 2.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Definições, com valores por omissão.
 */
function atlas_booking_settings() {
    $saved = get_option( 'atlas_booking', array() );
    $s     = array_merge(
        array(
            'days'         => '1,2,3,4,5',
            'windows'      => '10:00-12:30,14:30-18:00',
            'duration'     => 30,
            'notice_hours' => 18,
            'horizon_days' => 21,
            'tz'           => 'Europe/Lisbon',
            'closed'       => '2027-01-01',
            'ics_url'      => '',
            'note_pt'      => 'A conversa é por videochamada. Enviamos a ligação por email antes da hora marcada. Se preferir telefone, responda a este email com o seu número.',
            'note_en'      => 'The conversation is a video call. We send the link by email before the booked time. If you prefer a phone call, reply to this email with your number.',
        ),
        is_array( $saved ) ? $saved : array()
    );
    $s['duration']     = max( 10, min( 120, (int) $s['duration'] ) );
    $s['notice_hours'] = max( 0, min( 168, (int) $s['notice_hours'] ) );
    $s['horizon_days'] = max( 1, min( 90, (int) $s['horizon_days'] ) );
    try {
        new DateTimeZone( $s['tz'] );
    } catch ( Exception $e ) {
        $s['tz'] = 'Europe/Lisbon';
    }
    return $s;
}

/**
 * Registo das marcações (só visível na administração).
 */
function atlas_booking_register() {
    register_post_type(
        'atlas_booking',
        array(
            'labels'       => array(
                'name'          => 'Marcações',
                'singular_name' => 'Marcação',
                'menu_name'     => 'Marcações',
                'all_items'     => 'Todas as marcações',
                'edit_item'     => 'Ver marcação',
            ),
            'public'       => false,
            'show_ui'      => true,
            'show_in_menu' => true,
            'menu_icon'    => 'dashicons-calendar-alt',
            'supports'     => array( 'title', 'editor' ),
            'capabilities' => array( 'create_posts' => 'do_not_allow' ),
            'map_meta_cap' => true,
        )
    );
}
add_action( 'init', 'atlas_booking_register' );

/**
 * Intervalos já marcados no site, entre dois instantes.
 */
function atlas_booking_taken( $from, $to ) {
    $ids = get_posts(
        array(
            'post_type'   => 'atlas_booking',
            'post_status' => 'private',
            'numberposts' => 500,
            'fields'      => 'ids',
            'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
                array(
                    'key'     => '_atlas_start',
                    'value'   => array( (int) $from - 7200, (int) $to ),
                    'type'    => 'NUMERIC',
                    'compare' => 'BETWEEN',
                ),
            ),
        )
    );
    $out = array();
    foreach ( $ids as $id ) {
        $out[] = array( (int) get_post_meta( $id, '_atlas_start', true ), (int) get_post_meta( $id, '_atlas_end', true ) );
    }
    return $out;
}

/**
 * Lê uma data iCal (com Z, com TZID ou flutuante). Devolve null em eventos de dia inteiro.
 */
function atlas_booking_ics_time( $params, $value, DateTimeZone $default_tz ) {
    if ( false !== stripos( $params, 'VALUE=DATE' ) && false === stripos( $params, 'VALUE=DATE-TIME' ) ) {
        return null;
    }
    if ( ! preg_match( '/^(\d{8})T(\d{6})(Z?)$/', trim( $value ), $m ) ) {
        return null;
    }
    $tz = $default_tz;
    if ( 'Z' === $m[3] ) {
        $tz = new DateTimeZone( 'UTC' );
    } elseif ( preg_match( '/TZID=([^;:]+)/i', $params, $t ) ) {
        try {
            $tz = new DateTimeZone( trim( $t[1], '"' ) );
        } catch ( Exception $e ) {
            $tz = $default_tz;
        }
    }
    $dt = DateTimeImmutable::createFromFormat( 'Ymd His', $m[1] . ' ' . $m[2], $tz );
    return $dt ? $dt : null;
}

/**
 * Intervalos ocupados num texto iCal, entre dois instantes.
 * Suporta eventos simples e repetições diárias e semanais (INTERVAL, BYDAY, UNTIL, COUNT, EXDATE).
 * Eventos de dia inteiro, cancelados ou marcados como «livre» não contam.
 */
function atlas_booking_ics_busy( $ics, $from, $to, DateTimeZone $tz ) {
    $ics   = preg_replace( "/\r?\n[ \t]/", '', (string) $ics );
    $busy  = array();
    $days  = array( 'MO' => 1, 'TU' => 2, 'WE' => 3, 'TH' => 4, 'FR' => 5, 'SA' => 6, 'SU' => 7 );
    if ( ! preg_match_all( '/BEGIN:VEVENT(.*?)END:VEVENT/s', $ics, $events ) ) {
        return $busy;
    }
    foreach ( $events[1] as $ev ) {
        if ( preg_match( '/^TRANSP:TRANSPARENT/mi', $ev ) || preg_match( '/^STATUS:CANCELLED/mi', $ev ) ) {
            continue;
        }
        if ( ! preg_match( '/^DTSTART([^:\r\n]*):([^\r\n]+)/mi', $ev, $ds ) ) {
            continue;
        }
        $start = atlas_booking_ics_time( $ds[1], $ds[2], $tz );
        if ( ! $start ) {
            continue;
        }
        $length = 3600;
        if ( preg_match( '/^DTEND([^:\r\n]*):([^\r\n]+)/mi', $ev, $de ) ) {
            $end = atlas_booking_ics_time( $de[1], $de[2], $tz );
            if ( $end ) {
                $length = max( 60, $end->getTimestamp() - $start->getTimestamp() );
            }
        }
        if ( ! preg_match( '/^RRULE:([^\r\n]+)/mi', $ev, $rr ) ) {
            $s = $start->getTimestamp();
            if ( $s < $to && $s + $length > $from ) {
                $busy[] = array( $s, $s + $length );
            }
            continue;
        }
        $rule = array();
        foreach ( explode( ';', trim( $rr[1] ) ) as $part ) {
            $kv = explode( '=', $part, 2 );
            if ( 2 === count( $kv ) ) {
                $rule[ strtoupper( $kv[0] ) ] = strtoupper( $kv[1] );
            }
        }
        $freq = isset( $rule['FREQ'] ) ? $rule['FREQ'] : '';
        if ( 'DAILY' !== $freq && 'WEEKLY' !== $freq ) {
            // Repetições mensais ou anuais: conta só a primeira ocorrência.
            $s = $start->getTimestamp();
            if ( $s < $to && $s + $length > $from ) {
                $busy[] = array( $s, $s + $length );
            }
            continue;
        }
        $interval = isset( $rule['INTERVAL'] ) ? max( 1, (int) $rule['INTERVAL'] ) : 1;
        $count    = isset( $rule['COUNT'] ) ? (int) $rule['COUNT'] : 0;
        $until    = $to;
        if ( isset( $rule['UNTIL'] ) && preg_match( '/^(\d{8})(T(\d{6})Z?)?$/', $rule['UNTIL'], $u ) ) {
            $ud = DateTimeImmutable::createFromFormat( 'Ymd His', $u[1] . ' ' . ( isset( $u[3] ) ? $u[3] : '235959' ), new DateTimeZone( 'UTC' ) );
            if ( $ud ) {
                $until = min( $to, $ud->getTimestamp() );
            }
        }
        $by = array();
        if ( 'WEEKLY' === $freq && ! empty( $rule['BYDAY'] ) ) {
            foreach ( explode( ',', $rule['BYDAY'] ) as $d ) {
                if ( isset( $days[ $d ] ) ) {
                    $by[] = $days[ $d ];
                }
            }
        }
        $ex = array();
        if ( preg_match_all( '/^EXDATE([^:\r\n]*):([^\r\n]+)/mi', $ev, $xs, PREG_SET_ORDER ) ) {
            foreach ( $xs as $x ) {
                foreach ( explode( ',', $x[2] ) as $xv ) {
                    $xd = atlas_booking_ics_time( $x[1], $xv, $tz );
                    if ( $xd ) {
                        $ex[ $xd->getTimestamp() ] = true;
                    }
                }
            }
        }
        $week0 = (int) $start->modify( 'monday this week' )->setTime( 0, 0 )->format( 'U' );
        $n     = 0;
        $cur   = $start;
        for ( $i = 0; $i < 1500; $i++ ) {
            $s = $cur->getTimestamp();
            if ( $s > $until ) {
                break;
            }
            $ok = true;
            if ( 'WEEKLY' === $freq ) {
                $weeks = (int) floor( ( (int) $cur->modify( 'monday this week' )->setTime( 0, 0 )->format( 'U' ) - $week0 + 43200 ) / 604800 );
                $ok    = ( 0 === $weeks % $interval ) && ( $by ? in_array( (int) $cur->format( 'N' ), $by, true ) : $cur->format( 'N' ) === $start->format( 'N' ) );
            } elseif ( $interval > 1 ) {
                $ok = ( 0 === $i % $interval );
            }
            if ( $ok ) {
                $n++;
                if ( $count && $n > $count ) {
                    break;
                }
                if ( empty( $ex[ $s ] ) && $s < $to && $s + $length > $from ) {
                    $busy[] = array( $s, $s + $length );
                }
            }
            $cur = $cur->modify( '+1 day' );
        }
    }
    return $busy;
}

/**
 * Intervalos ocupados no calendário do dono (se o endereço iCal estiver configurado).
 */
function atlas_booking_busy( $from, $to ) {
    $s = atlas_booking_settings();
    if ( empty( $s['ics_url'] ) ) {
        return array();
    }
    $key    = 'atlas_bk_busy_' . substr( md5( $s['ics_url'] . $s['horizon_days'] ), 0, 12 );
    $cached = get_transient( $key );
    if ( is_array( $cached ) ) {
        return $cached;
    }
    $res = wp_remote_get( $s['ics_url'], array( 'timeout' => 12, 'user-agent' => 'Mozilla/5.0 (compatible; AtlasTheme)' ) );
    if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
        set_transient( $key, array(), 120 );
        return array();
    }
    $busy = atlas_booking_ics_busy( wp_remote_retrieve_body( $res ), $from, $to, new DateTimeZone( $s['tz'] ) );
    set_transient( $key, $busy, 600 );
    return $busy;
}

/**
 * Horários livres: array( 'AAAA-MM-DD' => array( instante, ... ) ).
 */
function atlas_booking_free() {
    $s    = atlas_booking_settings();
    $tz   = new DateTimeZone( $s['tz'] );
    $now  = time();
    $min  = $now + $s['notice_hours'] * 3600;
    $day  = new DateTimeImmutable( 'today', $tz );
    $end  = $day->modify( '+' . $s['horizon_days'] . ' days' );
    $busy = array_merge( atlas_booking_taken( $now, $end->getTimestamp() ), atlas_booking_busy( $now, $end->getTimestamp() ) );
    $days = array_map( 'intval', explode( ',', $s['days'] ) );
    $len  = $s['duration'] * 60;
    $shut = array_map( 'trim', explode( ',', $s['closed'] ) );
    $out  = array();
    for ( $d = $day; $d < $end; $d = $d->modify( '+1 day' ) ) {
        if ( ! in_array( (int) $d->format( 'N' ), $days, true ) || in_array( $d->format( 'Y-m-d' ), $shut, true ) ) {
            continue;
        }
        foreach ( explode( ',', $s['windows'] ) as $w ) {
            if ( ! preg_match( '/^\s*(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})\s*$/', $w, $m ) ) {
                continue;
            }
            $t     = $d->modify( $m[1] );
            $close = $d->modify( $m[2] )->getTimestamp();
            while ( $t && $t->getTimestamp() + $len <= $close ) {
                $st   = $t->getTimestamp();
                $free = $st >= $min;
                foreach ( $busy as $b ) {
                    if ( $st < $b[1] && $st + $len > $b[0] ) {
                        $free = false;
                        break;
                    }
                }
                if ( $free ) {
                    $out[ $d->format( 'Y-m-d' ) ][] = $st;
                }
                $t = $t->modify( '+' . $s['duration'] . ' minutes' );
            }
        }
    }
    return $out;
}

/**
 * Data por extenso na língua pedida, na hora de Lisboa (ou do fuso configurado).
 */
function atlas_booking_when( $ts, $en, $with_time = true ) {
    $s   = atlas_booking_settings();
    $dt  = ( new DateTimeImmutable( '@' . (int) $ts ) )->setTimezone( new DateTimeZone( $s['tz'] ) );
    $wd  = $en ? array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ) : array( 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado', 'domingo' );
    $mo  = $en ? array( 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' ) : array( 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro' );
    $day = $wd[ (int) $dt->format( 'N' ) - 1 ] . ', ' . ( $en ? (int) $dt->format( 'j' ) . ' ' . $mo[ (int) $dt->format( 'n' ) - 1 ] : (int) $dt->format( 'j' ) . ' de ' . $mo[ (int) $dt->format( 'n' ) - 1 ] );
    return $with_time ? $day . ( $en ? ' at ' : ' às ' ) . $dt->format( 'H:i' ) : $day;
}

/**
 * Limite de pedidos por visitante e por dia, para formulários públicos.
 */
function atlas_booking_rate_ok( $bucket, $per_ip, $per_day ) {
    $ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    $k1  = 'atlas_' . $bucket . '_ip_' . substr( hash( 'sha256', $ip . wp_salt( 'nonce' ) ), 0, 24 );
    $k2  = 'atlas_' . $bucket . '_day_' . gmdate( 'Ymd' );
    $n1  = (int) get_transient( $k1 );
    $n2  = (int) get_transient( $k2 );
    if ( $n1 >= $per_ip || $n2 >= $per_day ) {
        return false;
    }
    set_transient( $k1, $n1 + 1, DAY_IN_SECONDS );
    set_transient( $k2, $n2 + 1, DAY_IN_SECONDS );
    return true;
}

/**
 * Envia um email com um convite de calendário em anexo.
 */
function atlas_booking_mail( $to, $subject, $body, $ics, $reply_to ) {
    $file = '';
    if ( $ics ) {
        $up   = wp_upload_dir();
        $dir  = trailingslashit( $up['basedir'] ) . 'atlas-tmp-' . wp_generate_password( 12, false );
        if ( wp_mkdir_p( $dir ) ) {
            $file = $dir . '/conversa.ics';
            file_put_contents( $file, $ics ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
        }
    }
    $ok = wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $reply_to ), $file ? array( $file ) : array() );
    if ( $file ) {
        @unlink( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
        @rmdir( dirname( $file ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
    }
    return $ok;
}

/**
 * Convite de calendário (iCal) de uma marcação.
 */
function atlas_booking_ics( $uid, $start, $end, $summary, $description, $owner ) {
    $esc = function ( $t ) {
        return str_replace( array( '\\', ';', ',', "\r\n", "\n" ), array( '\\\\', '\;', '\,', '\n', '\n' ), $t );
    };
    return implode(
        "\r\n",
        array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Atlas Invencivel//Marcacoes//PT',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:' . $uid . '@atlasinvencivel.pt',
            'DTSTAMP:' . gmdate( 'Ymd\THis\Z' ),
            'DTSTART:' . gmdate( 'Ymd\THis\Z', $start ),
            'DTEND:' . gmdate( 'Ymd\THis\Z', $end ),
            'SUMMARY:' . $esc( $summary ),
            'DESCRIPTION:' . $esc( $description ),
            'ORGANIZER;CN=Atlas Invencível:mailto:' . $owner,
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        )
    );
}

/**
 * Endereço da página de contacto na língua ativa.
 */
function atlas_booking_page_url() {
    $url = function_exists( 'atlas_page_url' ) ? atlas_page_url( array( 'contacto', 'contact', 'contact-2', 'contactos' ) ) : '';
    return $url ? $url : home_url( '/' );
}

/**
 * Pedido: horários livres.
 */
function atlas_booking_ajax_slots() {
    nocache_headers();
    $s    = atlas_booking_settings();
    $en   = isset( $_POST['lang'] ) && 'en' === sanitize_key( wp_unslash( $_POST['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
    $tz   = new DateTimeZone( $s['tz'] );
    $wd   = $en ? array( 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun' ) : array( 'seg', 'ter', 'qua', 'qui', 'sex', 'sáb', 'dom' );
    $mo   = $en ? array( 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' ) : array( 'jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez' );
    $days = array();
    foreach ( atlas_booking_free() as $date => $list ) {
        $d     = new DateTimeImmutable( $date, $tz );
        $slots = array();
        foreach ( $list as $ts ) {
            $slots[] = array( 'ts' => $ts, 't' => ( new DateTimeImmutable( '@' . $ts ) )->setTimezone( $tz )->format( 'H:i' ) );
        }
        $days[] = array(
            'date'  => $date,
            'wd'    => $wd[ (int) $d->format( 'N' ) - 1 ],
            'day'   => (int) $d->format( 'j' ),
            'mo'    => $mo[ (int) $d->format( 'n' ) - 1 ],
            'long'  => atlas_booking_when( $d->getTimestamp() + 43200, $en, false ),
            'slots' => $slots,
        );
    }
    wp_send_json_success( array( 'days' => $days, 'duration' => $s['duration'] ) );
}
add_action( 'wp_ajax_atlas_booking_slots', 'atlas_booking_ajax_slots' );
add_action( 'wp_ajax_nopriv_atlas_booking_slots', 'atlas_booking_ajax_slots' );

/**
 * Pedido: criar a marcação.
 */
function atlas_booking_ajax_create() {
    nocache_headers();
    $en  = isset( $_POST['lang'] ) && 'en' === sanitize_key( wp_unslash( $_POST['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
    $msg = function ( $pt, $eng ) use ( $en ) {
        return $en ? $eng : $pt;
    };
    if ( ! check_ajax_referer( 'atlas_theme_nonce', 'nonce', false ) ) {
        wp_send_json_error( array( 'message' => $msg( 'A página expirou. Atualize-a e tente outra vez.', 'The page expired. Refresh it and try again.' ) ), 403 );
    }
    if ( ! empty( $_POST['empresa'] ) ) { // ratoeira para robôs
        wp_send_json_success( array( 'when' => '' ) );
    }
    $name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
    $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
    $site  = isset( $_POST['site'] ) ? sanitize_text_field( wp_unslash( $_POST['site'] ) ) : '';
    $topic = isset( $_POST['topic'] ) ? sanitize_textarea_field( wp_unslash( $_POST['topic'] ) ) : '';
    $ts    = isset( $_POST['ts'] ) ? (int) $_POST['ts'] : 0;
    if ( mb_strlen( $name ) < 2 || ! is_email( $email ) || mb_strlen( $topic ) > 2000 ) {
        wp_send_json_error( array( 'message' => $msg( 'Confirme o nome e o email.', 'Check the name and the email.' ) ), 400 );
    }
    $free = false;
    foreach ( atlas_booking_free() as $list ) {
        if ( in_array( $ts, $list, true ) ) {
            $free = true;
            break;
        }
    }
    if ( ! $free ) {
        wp_send_json_error( array( 'message' => $msg( 'Esse horário acabou de ser ocupado. Escolha outro.', 'That time has just been taken. Choose another.' ), 'reload' => true ), 409 );
    }
    if ( ! atlas_booking_rate_ok( 'bk', 3, 30 ) ) {
        wp_send_json_error( array( 'message' => $msg( 'Demasiados pedidos hoje. Escreva-nos por email.', 'Too many requests today. Write to us by email.' ) ), 429 );
    }
    // Trinco: só o primeiro pedido para este horário passa.
    if ( ! add_option( 'atlas_bk_lock_' . $ts, 1, '', 'no' ) ) {
        wp_send_json_error( array( 'message' => $msg( 'Esse horário acabou de ser ocupado. Escolha outro.', 'That time has just been taken. Choose another.' ), 'reload' => true ), 409 );
    }
    $s     = atlas_booking_settings();
    $end   = $ts + $s['duration'] * 60;
    $token = wp_generate_password( 32, false );
    $id    = wp_insert_post(
        array(
            'post_type'    => 'atlas_booking',
            'post_status'  => 'private',
            'post_title'   => ( new DateTimeImmutable( '@' . $ts ) )->setTimezone( new DateTimeZone( $s['tz'] ) )->format( 'Y-m-d H:i' ) . ' · ' . $name,
            'post_content' => "Nome: $name\nEmail: $email\nTelefone: $phone\nSite: $site\nLíngua: " . ( $en ? 'inglês' : 'português' ) . "\n\nAssunto:\n$topic",
        )
    );
    if ( ! $id || is_wp_error( $id ) ) {
        delete_option( 'atlas_bk_lock_' . $ts );
        wp_send_json_error( array( 'message' => $msg( 'Não foi possível marcar. Escreva-nos por email.', 'We could not book it. Write to us by email.' ) ), 500 );
    }
    update_post_meta( $id, '_atlas_start', $ts );
    update_post_meta( $id, '_atlas_end', $end );
    update_post_meta( $id, '_atlas_token', $token );
    update_post_meta( $id, '_atlas_email', $email );
    update_post_meta( $id, '_atlas_name', $name );
    update_post_meta( $id, '_atlas_lang', $en ? 'en' : 'pt' );

    $owner  = function_exists( 'atlas_analise_owner_email' ) ? atlas_analise_owner_email() : get_option( 'admin_email' );
    $when   = atlas_booking_when( $ts, $en );
    $cancel = add_query_arg( 'cancelar', $token, atlas_booking_page_url() );
    $note   = $en ? $s['note_en'] : $s['note_pt'];
    $tzname = 'Europe/Lisbon' === $s['tz'] ? ( $en ? 'Lisbon time' : 'hora de Lisboa' ) : $s['tz'];

    $body = $en
        ? "Hello $name,\n\nYour first conversation with Atlas Invencível is booked for $when ($tzname), for {$s['duration']} minutes.\n\n$note\n\nThe calendar invitation is attached.\n\nIf you cannot make it, cancel here and choose another time:\n$cancel\n\nLuís Marques\nAtlas Invencível"
        : "Olá $name,\n\nA sua primeira conversa com a Atlas Invencível está marcada para $when ($tzname), durante {$s['duration']} minutos.\n\n$note\n\nO convite de calendário segue em anexo.\n\nSe não puder comparecer, cancele aqui e escolha outro horário:\n$cancel\n\nLuís Marques\nAtlas Invencível";
    $ics  = atlas_booking_ics( 'conversa-' . $id, $ts, $end, $en ? 'First conversation with Atlas Invencível' : 'Primeira conversa com a Atlas Invencível', $note, $owner );
    $sent = atlas_booking_mail( $email, $en ? "Booked: first conversation, $when" : "Marcado: primeira conversa, $when", $body, $ics, $owner );

    $lead = "Nova marcação no site.\n\nQuando: " . atlas_booking_when( $ts, false ) . " ($tzname)\nNome: $name\nEmail: $email\nTelefone: $phone\nSite: $site\nLíngua: " . ( $en ? 'inglês' : 'português' ) . "\n\nAssunto:\n$topic\n\nCancelar: $cancel";
    atlas_booking_mail( $owner, "Nova marcação: $name, " . atlas_booking_when( $ts, false ), $lead, atlas_booking_ics( 'conversa-' . $id, $ts, $end, "Primeira conversa: $name", "$email\n$phone\n$site\n\n$topic", $owner ), $email );

    wp_send_json_success( array( 'when' => $when . ' (' . $tzname . ')', 'mailed' => (bool) $sent ) );
}
add_action( 'wp_ajax_atlas_booking_create', 'atlas_booking_ajax_create' );
add_action( 'wp_ajax_nopriv_atlas_booking_create', 'atlas_booking_ajax_create' );

/**
 * Procura uma marcação ativa pela chave da ligação de cancelamento.
 */
function atlas_booking_by_token( $token ) {
    if ( ! preg_match( '/^[A-Za-z0-9]{32}$/', (string) $token ) ) {
        return 0;
    }
    $ids = get_posts(
        array(
            'post_type'   => 'atlas_booking',
            'post_status' => 'private',
            'numberposts' => 1,
            'fields'      => 'ids',
            'meta_key'    => '_atlas_token', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
            'meta_value'  => $token, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
        )
    );
    return $ids ? (int) $ids[0] : 0;
}

/**
 * Cancelamento, confirmado por botão (a ligação do email só mostra a pergunta).
 */
function atlas_booking_cancel() {
    $token = isset( $_POST['token'] ) ? sanitize_text_field( wp_unslash( $_POST['token'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
    $back  = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : home_url( '/' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
    $id    = atlas_booking_by_token( $token );
    $state = 'nao';
    if ( $id ) {
        $ts   = (int) get_post_meta( $id, '_atlas_start', true );
        $name = (string) get_post_meta( $id, '_atlas_name', true );
        wp_update_post( array( 'ID' => $id, 'post_status' => 'draft', 'post_title' => 'CANCELADA · ' . get_the_title( $id ) ) );
        delete_option( 'atlas_bk_lock_' . $ts );
        $owner = function_exists( 'atlas_analise_owner_email' ) ? atlas_analise_owner_email() : get_option( 'admin_email' );
        wp_mail( $owner, "Marcação cancelada: $name, " . atlas_booking_when( $ts, false ), "O visitante cancelou a conversa de " . atlas_booking_when( $ts, false ) . ".\n\nNome: $name\nEmail: " . get_post_meta( $id, '_atlas_email', true ) );
        $state = 'sim';
    }
    wp_safe_redirect( add_query_arg( 'cancelada', $state, remove_query_arg( 'cancelar', $back ) ) );
    exit;
}
add_action( 'admin_post_atlas_booking_cancel', 'atlas_booking_cancel' );
add_action( 'admin_post_nopriv_atlas_booking_cancel', 'atlas_booking_cancel' );

/**
 * Pedido: mensagem curta da página de contacto.
 */
function atlas_contact_ajax_send() {
    nocache_headers();
    $en  = isset( $_POST['lang'] ) && 'en' === sanitize_key( wp_unslash( $_POST['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
    $msg = function ( $pt, $eng ) use ( $en ) {
        return $en ? $eng : $pt;
    };
    if ( ! check_ajax_referer( 'atlas_theme_nonce', 'nonce', false ) ) {
        wp_send_json_error( array( 'message' => $msg( 'A página expirou. Atualize-a e tente outra vez.', 'The page expired. Refresh it and try again.' ) ), 403 );
    }
    if ( ! empty( $_POST['empresa'] ) ) {
        wp_send_json_success( array() );
    }
    $name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
    $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    $text  = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
    if ( mb_strlen( $name ) < 2 || ! is_email( $email ) || mb_strlen( $text ) < 5 || mb_strlen( $text ) > 4000 ) {
        wp_send_json_error( array( 'message' => $msg( 'Preencha o nome, o email e a mensagem.', 'Fill in the name, the email and the message.' ) ), 400 );
    }
    if ( ! atlas_booking_rate_ok( 'ct', 5, 60 ) ) {
        wp_send_json_error( array( 'message' => $msg( 'Demasiados pedidos hoje. Escreva-nos por email.', 'Too many requests today. Write to us by email.' ) ), 429 );
    }
    $owner = function_exists( 'atlas_analise_owner_email' ) ? atlas_analise_owner_email() : get_option( 'admin_email' );
    $ok    = wp_mail( $owner, "Mensagem do site: $name", "Nome: $name\nEmail: $email\nLíngua: " . ( $en ? 'inglês' : 'português' ) . "\n\n$text", array( 'Reply-To: ' . $email ) );
    if ( ! $ok ) {
        wp_send_json_error( array( 'message' => $msg( 'Não foi possível enviar. Escreva-nos por email.', 'We could not send it. Write to us by email.' ) ), 500 );
    }
    wp_send_json_success( array() );
}
add_action( 'wp_ajax_atlas_contact_send', 'atlas_contact_ajax_send' );
add_action( 'wp_ajax_nopriv_atlas_contact_send', 'atlas_contact_ajax_send' );

/**
 * Definições na administração: Definições > Marcações.
 */
function atlas_booking_admin_menu() {
    add_options_page( 'Marcações', 'Marcações', 'manage_options', 'atlas-booking', 'atlas_booking_admin_page' );
}
add_action( 'admin_menu', 'atlas_booking_admin_menu' );

function atlas_booking_admin_init() {
    register_setting(
        'atlas_booking',
        'atlas_booking',
        array(
            'type'              => 'array',
            'sanitize_callback' => function ( $in ) {
                $in  = is_array( $in ) ? $in : array();
                $out = array();
                foreach ( array( 'days', 'windows', 'tz', 'closed' ) as $k ) {
                    if ( isset( $in[ $k ] ) && '' !== trim( $in[ $k ] ) ) {
                        $out[ $k ] = preg_replace( '/[^0-9A-Za-z:,\-\/_ ]/', '', $in[ $k ] );
                    }
                }
                foreach ( array( 'duration', 'notice_hours', 'horizon_days' ) as $k ) {
                    if ( isset( $in[ $k ] ) && '' !== $in[ $k ] ) {
                        $out[ $k ] = (int) $in[ $k ];
                    }
                }
                foreach ( array( 'note_pt', 'note_en' ) as $k ) {
                    if ( isset( $in[ $k ] ) && '' !== trim( $in[ $k ] ) ) {
                        $out[ $k ] = sanitize_textarea_field( $in[ $k ] );
                    }
                }
                if ( ! empty( $in['ics_url'] ) ) {
                    $out['ics_url'] = esc_url_raw( trim( $in['ics_url'] ), array( 'https' ) );
                }
                return $out;
            },
        )
    );
}
add_action( 'admin_init', 'atlas_booking_admin_init' );

function atlas_booking_admin_page() {
    $s = atlas_booking_settings();
    $f = function ( $key, $label, $help, $type = 'text' ) use ( $s ) {
        echo '<tr><th scope="row"><label for="ab_' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
        if ( 'area' === $type ) {
            echo '<textarea class="large-text" rows="3" id="ab_' . esc_attr( $key ) . '" name="atlas_booking[' . esc_attr( $key ) . ']">' . esc_textarea( $s[ $key ] ) . '</textarea>';
        } else {
            echo '<input class="regular-text" type="' . esc_attr( $type ) . '" id="ab_' . esc_attr( $key ) . '" name="atlas_booking[' . esc_attr( $key ) . ']" value="' . esc_attr( $s[ $key ] ) . '" autocomplete="off">';
        }
        echo '<p class="description">' . esc_html( $help ) . '</p></td></tr>';
    };
    echo '<div class="wrap"><h1>Marcações</h1><form method="post" action="options.php">';
    settings_fields( 'atlas_booking' );
    echo '<table class="form-table" role="presentation">';
    $f( 'days', 'Dias', '1 é segunda-feira e 7 é domingo, separados por vírgulas.' );
    $f( 'windows', 'Horários', 'Períodos separados por vírgulas, por exemplo 10:00-12:30,14:30-18:00.' );
    $f( 'duration', 'Duração (minutos)', 'Duração de cada conversa.', 'number' );
    $f( 'notice_hours', 'Antecedência mínima (horas)', 'Ninguém consegue marcar para mais cedo do que isto.', 'number' );
    $f( 'horizon_days', 'Dias à frente', 'Até quantos dias à frente se pode marcar.', 'number' );
    $f( 'closed', 'Dias fechados', 'Datas sem marcações (feriados, férias), no formato AAAA-MM-DD, separadas por vírgulas.' );
    $f( 'tz', 'Fuso horário', 'Os horários acima e os mostrados no site estão neste fuso. Por omissão, Europe/Lisbon.' );
    $f( 'ics_url', 'Calendário (endereço secreto iCal)', 'Opcional. Com ele, as horas ocupadas no seu calendário deixam de aparecer no site. No Google Calendar: Definições do calendário > Endereço secreto no formato iCal.', 'password' );
    $f( 'note_pt', 'Nota no email (português)', 'Como decorre a conversa.', 'area' );
    $f( 'note_en', 'Nota no email (inglês)', 'Como decorre a conversa.', 'area' );
    echo '</table>';
    submit_button();
    echo '</form>';

    // Próximas conversas, com a mesma ligação de cancelamento que seguiu no email do visitante.
    $next = get_posts(
        array(
            'post_type'      => 'atlas_booking',
            'post_status'    => 'private',
            'posts_per_page' => 50,
            'meta_key'       => '_atlas_start',
            'orderby'        => 'meta_value_num',
            'order'          => 'ASC',
            'meta_query'     => array(
                array(
                    'key'     => '_atlas_start',
                    'value'   => time(),
                    'compare' => '>=',
                    'type'    => 'NUMERIC',
                ),
            ),
        )
    );
    echo '<h2>Próximas conversas</h2>';
    if ( ! $next ) {
        echo '<p>Não há conversas marcadas.</p>';
    } else {
        echo '<table class="widefat striped" style="max-width:900px"><thead><tr><th>Quando</th><th>Nome</th><th>Email</th><th></th></tr></thead><tbody>';
        foreach ( $next as $b ) {
            $link = add_query_arg( 'cancelar', get_post_meta( $b->ID, '_atlas_token', true ), atlas_booking_page_url() );
            printf(
                '<tr><td>%s</td><td>%s</td><td>%s</td><td><a class="atlas-bk-cancel" href="%s" target="_blank" rel="noopener">Abrir página de cancelamento</a></td></tr>',
                esc_html( atlas_booking_when( (int) get_post_meta( $b->ID, '_atlas_start', true ), false ) ),
                esc_html( get_post_meta( $b->ID, '_atlas_name', true ) ),
                esc_html( get_post_meta( $b->ID, '_atlas_email', true ) ),
                esc_url( $link )
            );
        }
        echo '</tbody></table>';
    }
    echo '</div>';
}
