<?php
/**
 * Standalone SupportCandy ticket export page.
 */
if ( ! defined( 'ABSPATH' ) ) {
	require_once __DIR__ . '/wp-load.php';
}

if ( ! is_user_logged_in() ) {
	wp_safe_redirect( wp_login_url( home_url( '/cits-export.php' ) ) );
	exit;
}

function cits_export_date_value( $value ) {
	if ( $value instanceof DateTimeInterface ) {
		return $value->format( 'Y-m-d H:i:s' );
	}
	return $value ? (string) $value : '';
}

$status_labels = array();
$priority_labels = array();
$category_labels = array();
$client_values = array();
$ticket_rows = WPSC_Ticket::find( array( 'items_per_page' => 0, 'is_active' => 1, 'orderby' => 'date_created', 'order' => 'DESC' ) )['results'];

foreach ( $ticket_rows as $ticket ) {
	$status_labels[ (string) $ticket->status->name ] = (string) $ticket->status->name;
	$priority_labels[ (string) $ticket->priority->name ] = (string) $ticket->priority->name;
	$category_labels[ (string) $ticket->category->name ] = (string) $ticket->category->name;
	if ( ! empty( $ticket->cust_25 ) ) {
		$client = trim( (string) $ticket->cust_25 );
		$client_values[ $client ] = $client;
		if ( preg_match( '/^(.+?)\s+(?:-|–|:)\s+.+$/u', $client, $client_match ) ) {
			$client_group = trim( $client_match[1] );
		} elseif ( preg_match( '/^([^\s]+)\s+.+$/u', $client, $client_match ) ) {
			$client_group = trim( $client_match[1] );
			if ( $client_group ) $client_values[ $client_group ] = $client_group;
		}
	}
}

ksort( $status_labels, SORT_NATURAL | SORT_FLAG_CASE );
ksort( $priority_labels, SORT_NATURAL | SORT_FLAG_CASE );
ksort( $category_labels, SORT_NATURAL | SORT_FLAG_CASE );
ksort( $client_values, SORT_NATURAL | SORT_FLAG_CASE );

$filters = array(
	'start_date' => isset( $_GET['start_date'] ) ? sanitize_text_field( wp_unslash( $_GET['start_date'] ) ) : '',
	'end_date'   => isset( $_GET['end_date'] ) ? sanitize_text_field( wp_unslash( $_GET['end_date'] ) ) : '',
	'client'     => isset( $_GET['client'] ) ? sanitize_text_field( wp_unslash( $_GET['client'] ) ) : '',
	'category'   => isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : '',
	'status'     => isset( $_GET['status'] ) ? sanitize_text_field( wp_unslash( $_GET['status'] ) ) : '',
);
$date_pattern = '/^\d{4}-\d{2}-\d{2}$/';
$error = '';
foreach ( array( 'start_date', 'end_date' ) as $date_key ) {
	if ( $filters[ $date_key ] && ! preg_match( $date_pattern, $filters[ $date_key ] ) ) {
		$error = 'Dates must use YYYY-MM-DD format.';
	}
}
if ( $filters['start_date'] && $filters['end_date'] && $filters['start_date'] > $filters['end_date'] ) {
	$error = 'Start Date must be before or equal to End Date.';
}

if ( isset( $_GET['download'] ) && ! $error ) {
	$results = array();
	foreach ( $ticket_rows as $ticket ) {
		$client = (string) $ticket->cust_25;
		$status = (string) $ticket->status->name;
		$category = (string) $ticket->category->name;
		$created = cits_export_date_value( $ticket->date_created );
		if ( $filters['client'] && stripos( $client, $filters['client'] ) === false ) continue;
		if ( $filters['status'] && $filters['status'] !== $status ) continue;
		if ( $filters['category'] && $filters['category'] !== $category ) continue;
		if ( $filters['start_date'] && $created < $filters['start_date'] . ' 00:00:00' ) continue;
		if ( $filters['end_date'] && $created > $filters['end_date'] . ' 23:59:59' ) continue;
		$assignees = array();
		foreach ( array_filter( explode( '|', (string) $ticket->assigned_agent ) ) as $agent_id ) {
			$agent = get_user_by( 'id', (int) $agent_id );
			if ( $agent ) $assignees[] = $agent->display_name;
		}
		$results[] = array(
			$status,
			(string) $ticket->subject,
			$client,
			$category,
			(string) $ticket->priority->name,
			$created,
			cits_export_date_value( $ticket->date_updated ),
			cits_export_date_value( $ticket->date_closed ),
			implode( ', ', $assignees ),
			(string) $ticket->cust_26,
		);
	}
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="' . date( 'mdYHi' ) . '.csv"' );
	$output = fopen( 'php://output', 'w' );
	fwrite( $output, "\xEF\xBB\xBF" );
	fputcsv( $output, array( 'Status', 'Subject', 'Client', 'Category', 'Priority', 'Date Created', 'Date Updated', 'Date Closed', 'Assignee', 'Employee' ) );
	foreach ( $results as $row ) fputcsv( $output, $row );
	fclose( $output );
	exit;
}
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Export Tickets</title>
<style>
:root{--blue:#1257a6;--blue-dark:#0b3d78;--border:#dfe6ef;--text:#19324d;--muted:#63758a;--surface:#fff;--bg:#f4f7fb}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--text);font:15px/1.5 Arial,sans-serif}.navbar{background:var(--blue-dark);color:#fff;padding:16px 24px}.navbar-inner,.card{max-width:1050px;margin:auto}.navbar a{color:#fff;text-decoration:none;font-weight:700}.card{background:var(--surface);margin:36px auto;padding:30px;border:1px solid var(--border);border-radius:8px;box-shadow:0 5px 18px #18395d12}h1{margin:0 0 8px;font-size:28px}.muted{color:var(--muted)}.notice{background:#fff4d6;border:1px solid #edcf79;padding:12px;border-radius:5px;margin:18px 0}.filter-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin:24px 0}label{display:grid;gap:6px;font-weight:700}input,select{width:100%;padding:11px;border:1px solid #b9c7d8;border-radius:5px;background:#fff;color:var(--text)}.actions{display:flex;gap:10px;align-items:center}.button{display:inline-block;background:var(--blue);border:0;border-radius:5px;color:#fff;cursor:pointer;font-weight:700;padding:11px 17px;text-decoration:none}.button:hover{background:var(--blue-dark)}.secondary{background:#fff;border:1px solid var(--blue);color:var(--blue)}@media(max-width:700px){.card{margin:18px 12px;padding:22px}.filter-grid{grid-template-columns:1fr}.navbar{padding:14px 16px}}
</style>
</head>
<body>
<nav class="navbar"><div class="navbar-inner"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Client Issues Ticketing System</a></div></nav>
<main class="card">
<h1>Export Tickets</h1><p class="muted">Choose any combination of filters, then download the matching tickets as CSV.</p>
<?php if ( $error ) : ?><div class="notice" role="alert"><?php echo esc_html( $error ); ?></div><?php endif; ?>
<form method="get">
<div class="filter-grid">
<label>Start Date<input type="date" name="start_date" value="<?php echo esc_attr( $filters['start_date'] ); ?>"></label>
<label>End Date<input type="date" name="end_date" value="<?php echo esc_attr( $filters['end_date'] ); ?>"></label>
<label>Client<input type="text" name="client" list="cits-client-options" value="<?php echo esc_attr( $filters['client'] ); ?>" placeholder="All clients or type a keyword"><datalist id="cits-client-options"><?php foreach ( $client_values as $value ) : ?><option value="<?php echo esc_attr( $value ); ?>"></option><?php endforeach; ?></datalist></label>
<label>Category<select name="category"><option value="">All</option><?php foreach ( $category_labels as $value ) : ?><option value="<?php echo esc_attr( $value ); ?>"<?php selected( $filters['category'], $value ); ?>><?php echo esc_html( $value ); ?></option><?php endforeach; ?></select></label>
<label>Status<select name="status"><option value="">All</option><?php foreach ( $status_labels as $value ) : ?><option value="<?php echo esc_attr( $value ); ?>"<?php selected( $filters['status'], $value ); ?>><?php echo esc_html( $value ); ?></option><?php endforeach; ?></select></label>
</div>
<div class="actions"><button class="button" type="submit" name="download" value="1">Download CSV</button><a class="button secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to ticket list</a></div>
</form>
</main>
</body>
</html>
