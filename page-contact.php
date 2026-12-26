<?php
/**
 * Template Name: Contact Page
 * Página de contacto: marcar a primeira conversa, escrever uma mensagem ou usar o email.
 *
 * @package AtlasTheme
 * @since 2.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$ac_email    = get_option( 'atlas_contact_email', get_option( 'admin_email' ) );
$ac_location = get_option( 'atlas_contact_location', 'Porto, Portugal' );
$ac_lang     = function_exists( 'atlas_lang' ) && 'en' === atlas_lang() ? 'en' : 'pt';
$ac_self     = get_permalink();
$ac_settings = atlas_booking_settings();

// Ligação de cancelamento vinda do email, e resultado do cancelamento.
$ac_token  = isset( $_GET['cancelar'] ) ? sanitize_text_field( wp_unslash( $_GET['cancelar'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$ac_done   = isset( $_GET['cancelada'] ) ? sanitize_key( wp_unslash( $_GET['cancelada'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$ac_cancel = $ac_token ? atlas_booking_by_token( $ac_token ) : 0;
?>

<div class="ah ac">

<section class="ac-head">
    <div class="ah-w">
        <h1><?php atlas_te( 'Marque uma primeira conversa.', 'Book a first conversation.' ); ?></h1>
        <p class="ah-lead"><?php echo esc_html( sprintf( atlas_t( '%d minutos, sem compromisso. Diz-nos o que precisa e, 24 horas depois, tem a proposta escrita.', '%d minutes, no commitment. You tell us what you need and, 24 hours later, you have the written proposal.' ), $ac_settings['duration'] ) ); ?></p>
    </div>
</section>

<section class="ac-body">
    <div class="ah-w ac-cols">

        <div class="ac-book">
            <?php if ( $ac_token && $ac_cancel ) : ?>
                <div class="ac-notice">
                    <h2 class="ah-h3"><?php atlas_te( 'Cancelar esta conversa?', 'Cancel this conversation?' ); ?></h2>
                    <p><?php echo esc_html( atlas_booking_when( (int) get_post_meta( $ac_cancel, '_atlas_start', true ), 'en' === $ac_lang ) ); ?></p>
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <input type="hidden" name="action" value="atlas_booking_cancel">
                        <input type="hidden" name="token" value="<?php echo esc_attr( $ac_token ); ?>">
                        <input type="hidden" name="back" value="<?php echo esc_url( $ac_self ); ?>">
                        <button class="ah-btn ah-btn-ink" type="submit"><?php atlas_te( 'Sim, cancelar', 'Yes, cancel' ); ?></button>
                        <a class="ah-btn ah-btn-line" href="<?php echo esc_url( $ac_self ); ?>"><?php atlas_te( 'Manter', 'Keep it' ); ?></a>
                    </form>
                </div>
            <?php elseif ( $ac_token ) : ?>
                <p class="ac-notice"><?php atlas_te( 'Esta marcação já não existe. Pode escolher um novo horário abaixo.', 'This booking no longer exists. You can choose a new time below.' ); ?></p>
            <?php elseif ( 'sim' === $ac_done ) : ?>
                <p class="ac-notice"><?php atlas_te( 'Conversa cancelada. Pode escolher outro horário abaixo.', 'Conversation cancelled. You can choose another time below.' ); ?></p>
            <?php endif; ?>

            <div class="ac-widget" data-atlas-booking data-lang="<?php echo esc_attr( $ac_lang ); ?>">
                <div class="ac-step" data-bk-step="pick">
                    <h2 class="ah-h3"><?php atlas_te( '1. Escolha o dia', '1. Choose the day' ); ?></h2>
                    <div class="ac-days" data-bk-days role="listbox" aria-label="<?php echo esc_attr( atlas_t( 'Dias disponíveis', 'Available days' ) ); ?>">
                        <p class="ah-kind" data-bk-loading><?php atlas_te( 'A ver os horários livres…', 'Checking free times…' ); ?></p>
                    </div>
                    <h2 class="ah-h3 ac-h-times" data-bk-times-title hidden><?php atlas_te( '2. Escolha a hora', '2. Choose the time' ); ?> <span class="ah-kind"><?php echo esc_html( 'Europe/Lisbon' === $ac_settings['tz'] ? atlas_t( 'hora de Lisboa', 'Lisbon time' ) : $ac_settings['tz'] ); ?></span></h2>
                    <div class="ac-times" data-bk-times></div>
                </div>

                <form class="ac-form" data-bk-form hidden novalidate>
                    <h2 class="ah-h3"><?php atlas_te( '3. Os seus dados', '3. Your details' ); ?></h2>
                    <p class="ac-chosen"><span data-bk-chosen></span> <button type="button" class="ac-link" data-bk-change><?php atlas_te( 'Mudar', 'Change' ); ?></button></p>
                    <p class="ac-hp" aria-hidden="true"><label>Empresa <input type="text" name="empresa" tabindex="-1" autocomplete="off"></label></p>
                    <label class="ac-field"><span><?php atlas_te( 'Nome', 'Name' ); ?></span><input type="text" name="name" autocomplete="name" required></label>
                    <label class="ac-field"><span>Email</span><input type="email" name="email" autocomplete="email" required></label>
                    <label class="ac-field"><span><?php atlas_te( 'Telefone (opcional)', 'Phone (optional)' ); ?></span><input type="tel" name="phone" autocomplete="tel"></label>
                    <label class="ac-field"><span><?php atlas_te( 'Site atual (opcional)', 'Current website (optional)' ); ?></span><input type="text" name="site" inputmode="url" autocomplete="url"></label>
                    <label class="ac-field"><span><?php atlas_te( 'Sobre o que quer falar? (opcional)', 'What would you like to talk about? (optional)' ); ?></span><textarea name="topic" rows="3" maxlength="2000"></textarea></label>
                    <button class="ah-btn ah-btn-blue" type="submit"><?php atlas_te( 'Confirmar marcação', 'Confirm booking' ); ?></button>
                    <p class="ac-msg" data-bk-msg role="status" aria-live="polite"></p>
                    <p class="ah-hint"><?php atlas_te( 'Usamos os seus dados só para esta conversa.', 'We use your details only for this conversation.' ); ?></p>
                </form>

                <div class="ac-ok" data-bk-ok hidden>
                    <h2 class="ah-h3"><?php atlas_te( 'Está marcado.', 'You are booked.' ); ?></h2>
                    <p data-bk-ok-when></p>
                    <p class="ah-kind"><?php atlas_te( 'Enviámos a confirmação por email, com o convite de calendário e a ligação para cancelar.', 'We have sent the confirmation by email, with the calendar invitation and the link to cancel.' ); ?></p>
                </div>

                <p class="ac-empty" data-bk-empty hidden><?php atlas_te( 'Sem horários livres nos próximos dias. Escreva-nos e combinamos uma hora.', 'No free times in the coming days. Write to us and we will arrange a time.' ); ?></p>
            </div>
        </div>

        <aside class="ac-side">
            <h2 class="ah-h3"><?php atlas_te( 'Prefere escrever?', 'Prefer to write?' ); ?></h2>
            <p class="ah-kind"><?php atlas_te( 'Respondemos em 24 horas.', 'We reply within 24 hours.' ); ?></p>
            <form class="ac-form" data-atlas-contact data-lang="<?php echo esc_attr( $ac_lang ); ?>" novalidate>
                <p class="ac-hp" aria-hidden="true"><label>Empresa <input type="text" name="empresa" tabindex="-1" autocomplete="off"></label></p>
                <label class="ac-field"><span><?php atlas_te( 'Nome', 'Name' ); ?></span><input type="text" name="name" autocomplete="name" required></label>
                <label class="ac-field"><span>Email</span><input type="email" name="email" autocomplete="email" required></label>
                <label class="ac-field"><span><?php atlas_te( 'Mensagem', 'Message' ); ?></span><textarea name="message" rows="4" maxlength="4000" required></textarea></label>
                <button class="ah-btn ah-btn-ink" type="submit"><?php atlas_te( 'Enviar mensagem', 'Send message' ); ?></button>
                <p class="ac-msg" data-ct-msg role="status" aria-live="polite"></p>
            </form>

            <dl class="ac-direct">
                <dt><?php atlas_te( 'Email direto', 'Direct email' ); ?></dt>
                <dd><a href="<?php echo esc_url( 'mailto:' . $ac_email ); ?>"><?php echo esc_html( $ac_email ); ?></a></dd>
                <dt><?php atlas_te( 'Onde estamos', 'Where we are' ); ?></dt>
                <dd><?php echo esc_html( $ac_location ); ?></dd>
            </dl>
        </aside>

    </div>
</section>

</div>

<?php
get_footer();
