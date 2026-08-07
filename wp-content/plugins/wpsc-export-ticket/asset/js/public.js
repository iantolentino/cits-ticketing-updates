/**
 * Export tickets
 */
function wpsc_get_export_tickets(nonce) {

	var startDate = window.prompt('Export tickets from date (YYYY-MM-DD). Leave blank for all dates:', '');
	if (startDate === null) {
		return;
	}
	var endDate = window.prompt('Export tickets through date (YYYY-MM-DD). Leave blank for all dates:', '');
	if (endDate === null) {
		return;
	}

	var data = {
		action: 'wpsc_get_export_tickets',
		_ajax_nonce: nonce,
		start_date: startDate.trim(),
		end_date: endDate.trim()
	};
	jQuery.post(
		supportcandy.ajax_url,
		data,
		function (res) {
			var obj = jQuery.parseJSON( res );
			if ( ! obj.url_to_export ) {
				window.alert('Unable to create the export. Please check the dates and try again.');
				return;
			}
			var wpsc_export = document.createElement('a');
			wpsc_export.href = obj.url_to_export;
			wpsc_export.setAttribute('target', '_blank');
			wpsc_export.click();
			// window.open( obj.url_to_export,'_blank' );
			setTimeout(function() {
				wpsc_export.remove();
			}, 1000);
		}
	);
}

function wpsc_cits_add_export_button() {
	var $ = jQuery;
	if (!$('#wpsc-more-actions-btn').length || $('#wpsc-cits-export-btn').length) return;
	if (supportcandy.ticketList && supportcandy.ticketList.filters && typeof wpsc_get_tickets === 'function') {
		supportcandy.ticketList.filters.orderby = 'date_updated';
		supportcandy.ticketList.filters.order = 'DESC';
		supportcandy.ticketList.filters.page_no = 1;
		wpsc_get_tickets();
	}
	$('<button type="button" id="wpsc-cits-export-btn" class="wpsc-button small secondary">Export</button>').insertAfter('#wpsc-more-actions-btn').on('click', function () {
		if ($('#wpsc-cits-export-modal').length) { $('#wpsc-cits-export-modal').show(); return; }
		var actionUrl = window.location.origin + '/cits-export.php';
		var $modal = $('<div id="wpsc-cits-export-modal" class="wpsc-cits-export-modal"><div class="wpsc-cits-export-dialog"><button type="button" class="wpsc-cits-export-close" aria-label="Close">&times;</button><h3>Export Tickets</h3><p>Select filters for the CSV export.</p><form action="' + actionUrl + '" method="get"><input type="hidden" name="download" value="1"><label>Start Date<input type="date" name="start_date"></label><label>End Date<input type="date" name="end_date"></label><label>Client<select name="client"><option value="">All</option></select></label><label>Category<select name="category"><option value="">All</option></select></label><label>Status<select name="status"><option value="">All</option></select></label><div class="wpsc-cits-export-actions"><button type="submit" class="wpsc-button small primary">Download CSV</button><button type="button" class="wpsc-button small secondary wpsc-cits-export-cancel">Cancel</button></div></form></div></div>');
		$('body').append($modal);
		$modal.on('click', function (event) {
			if (event.target === this || $(event.target).hasClass('wpsc-cits-export-close')) $modal.hide();
			if ($(event.target).hasClass('wpsc-cits-export-cancel')) $modal.hide();
		});
		$.post(supportcandy.ajax_url, {action: 'wpsc_get_export_filter_options'}, function (response) {
			if (!response.success) return;
			$.each(response.data, function (name, values) { var $select = $modal.find('select[name="' + name + '"]'); $.each(values, function (_, value) { $('<option>').val(value).text(value).appendTo($select); }); });
		}, 'json');
	});
	return;
	// Keep the normal SupportCandy ticket list state untouched until the filter is redesigned.
	$('<button type="button" id="wpsc-cits-filter-btn" class="wpsc-button small secondary">Filter Client</button>').insertAfter('#wpsc-cits-export-btn').on('click', function () {
		if ($('#wpsc-cits-filter-modal').length) { $('#wpsc-cits-filter-modal').show(); return; }
		var $modal = $('<div id="wpsc-cits-filter-modal" class="wpsc-cits-export-modal"><div class="wpsc-cits-export-dialog"><button type="button" class="wpsc-cits-export-close">&times;</button><h3>Filter by Client</h3><form><label>Client<input type="text" name="client" list="wpsc-cits-client-options" placeholder="All clients or type a keyword"><datalist id="wpsc-cits-client-options"></datalist></label><div class="wpsc-cits-export-actions"><button type="submit" class="wpsc-button small primary">Apply Filter</button><button type="button" class="wpsc-button small secondary wpsc-cits-export-cancel">Cancel</button></div></form></div></div>');
		$('body').append($modal);
		$modal.on('click', function (event) { if (event.target === this || $(event.target).hasClass('wpsc-cits-export-close') || $(event.target).hasClass('wpsc-cits-export-cancel')) $modal.hide(); });
		$modal.find('form').on('submit', function (event) { event.preventDefault(); var client = $modal.find('[name="client"]').val().trim(); if (!client) { $modal.hide(); return; } var matches = []; $modal.find('#wpsc-cits-client-options option').each(function () { if (String($(this).val()).toLowerCase().indexOf(client.toLowerCase()) !== -1) matches.push($(this).val()); }); if (!matches.length) { window.alert('No matching client tickets were found.'); return; } var current = supportcandy.ticketList.filters || {}; supportcandy.ticketList.filters = {filterSlug: 'custom', 'parent-filter': 'all', filters: JSON.stringify([[{slug: 'cust_25', operator: 'IN', operand_val_1: matches.join('\n')}]]), orderby: 'date_updated', order: 'DESC', page_no: 1}; $modal.hide(); wpsc_get_tickets(); });
		$.post(supportcandy.ajax_url, {action: 'wpsc_get_export_filter_options'}, function (response) { if (!response.success) return; $.each(response.data.client || [], function (_, value) { $('<option>').val(value).appendTo($modal.find('#wpsc-cits-client-options')); }); }, 'json');
	});
	return;
	$('<button type="button" id="wpsc-cits-filter-btn" class="wpsc-button small secondary">Filter</button>').insertAfter('#wpsc-cits-export-btn').on('click', function () {
		if ($('#wpsc-cits-filter-modal').length) { $('#wpsc-cits-filter-modal').show(); return; }
		var $modal = $('<div id="wpsc-cits-filter-modal" class="wpsc-cits-export-modal"><div class="wpsc-cits-export-dialog"><button type="button" class="wpsc-cits-export-close" aria-label="Close">&times;</button><h3>Filter Tickets</h3><p>Show tickets for a specific client and category.</p><form><label>Client<select name="client"><option value="">All Clients</option></select></label><label>Category<select name="category"><option value="">All Categories</option></select></label><div class="wpsc-cits-export-actions"><button type="submit" class="wpsc-button small primary">Apply Filter</button><button type="button" class="wpsc-button small secondary wpsc-cits-export-cancel">Clear</button></div></form></div></div>');
		$('body').append($modal);
		$modal.on('click', function (event) { if (event.target === this || $(event.target).hasClass('wpsc-cits-export-close') || $(event.target).hasClass('wpsc-cits-export-cancel')) $modal.hide(); });
		$modal.find('form').on('submit', function (event) {
			event.preventDefault();
			var conditions = [], filters = [], client = $modal.find('[name="client"]').val(), category = $modal.find('[name="category"]').val();
			if (client) conditions.push({slug: 'cust_25', operator: 'LIKE', operand_val_1: client});
			if (category) conditions.push({slug: 'category', operator: '=', operand_val_1: category});
			if (conditions.length) filters.push(conditions);
			var current = (window.supportcandy.ticketList && window.supportcandy.ticketList.filters) || {};
			window.supportcandy.ticketList.filters = {filterSlug: 'custom', 'parent-filter': 'all', filters: JSON.stringify(filters), orderby: current.orderby || 'date_updated', order: current.order || 'DESC', page_no: 1};
			$modal.hide();
			if (typeof wpsc_get_tickets === 'function') wpsc_get_tickets();
		});
		$.post(supportcandy.ajax_url, {action: 'wpsc_get_export_filter_options'}, function (response) {
			if (!response.success) return;
			$.each(response.data.client || [], function (_, value) { $('<option>').val(value).text(value).appendTo($modal.find('[name="client"]')); });
			$.each(response.data.category || [], function (_, value) { $('<option>').val(response.data.category_ids[value] || value).text(value).appendTo($modal.find('[name="category"]')); });
		}, 'json');
	});
}

jQuery(function () {
	if (typeof supportcandy !== 'undefined' && supportcandy.ticketList && supportcandy.ticketList.filters && typeof wpsc_get_tickets === 'function') {
		supportcandy.ticketList.filters.orderby = 'date_updated';
		supportcandy.ticketList.filters.order = 'DESC';
		supportcandy.ticketList.filters.page_no = 1;
		wpsc_get_tickets();
	}
	wpsc_cits_add_export_button();
	new MutationObserver(wpsc_cits_add_export_button).observe(document.body, {childList: true, subtree: true});
});
