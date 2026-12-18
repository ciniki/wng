<?php
//
// Description
// -----------
// This section displays a list of buttons 
// 
// Arguments
// ---------
// ciniki: 
// tnid:            The ID of the current tenant.
// 
// Returns
// ---------
// 
function ciniki_wng_processors_childpagebuttons(&$ciniki, $tnid, &$request, $section) {

    ciniki_core_loadMethod($ciniki, 'ciniki', 'core', 'private', 'makePermalink');

    $blocks = [];
    $s = isset($section['settings']) ? $section['settings'] : array();

    //
    // Make sure parent page is specified and there are children
    //
    if( !isset($s['parent-page']) || !isset($request['site']['pages'][$s['parent-page']]['children']) ) {
        return array('stat'=>'ok', 'blocks'=>$blocks);
    }

    $parent = $request['site']['pages'][$s['parent-page']];
    $items = [];
    foreach($parent['children'] as $child_id) {
        if( !isset($request['site']['pages'][$child_id]) ) {
            continue;
        }
        $child = $request['site']['pages'][$child_id];
        $items[] = [
            'text' => $child['title'],
            'page' => $child['id'],
            'url' => '',
            ];
    }

    if( count($items) > 0 ) {
        $blocks[] = [
            'type' => 'buttons',
            'title' => isset($s['title']) ? $s['title'] : '',
            'level' => $section['sequence'] == 1 ? 1 : 2,
            'subtitle' => isset($s['subtitle']) ? $s['subtitle'] : '',
            'align' => isset($s['align']) ? $s['align'] : '',
            'class' => 'section-' . ciniki_core_makePermalink($ciniki, $section['label']),
            'items' => $items,
            ];
    }

    return array('stat'=>'ok', 'blocks'=>$blocks);
}
?>
