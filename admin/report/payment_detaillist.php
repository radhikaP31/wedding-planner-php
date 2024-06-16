<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg8.php" ?>
<?php include_once "ewmysql8.php" ?>
<?php include_once "phpfn8.php" ?>
<?php include_once "payment_detailinfo.php" ?>
<?php include_once "userfn8.php" ?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
$payment_detail_list = new cpayment_detail_list();
$Page =& $payment_detail_list;

// Page init
$payment_detail_list->Page_Init();

// Page main
$payment_detail_list->Page_Main();
?>
<?php include_once "header.php" ?>
<?php if ($payment_detail->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var payment_detail_list = new ew_Page("payment_detail_list");

// page properties
payment_detail_list.PageID = "list"; // page ID
payment_detail_list.FormID = "fpayment_detaillist"; // form ID
var EW_PAGE_ID = payment_detail_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
payment_detail_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
payment_detail_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
payment_detail_list.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
//-->

</script>
<?php } ?>
<?php if (($payment_detail->Export == "") || (EW_EXPORT_MASTER_RECORD && $payment_detail->Export == "print")) { ?>
<?php } ?>
<?php $payment_detail_list->ShowPageHeader(); ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$payment_detail_list->TotalRecs = $payment_detail->SelectRecordCount();
	} else {
		if ($payment_detail_list->Recordset = $payment_detail_list->LoadRecordset())
			$payment_detail_list->TotalRecs = $payment_detail_list->Recordset->RecordCount();
	}
	$payment_detail_list->StartRec = 1;
	if ($payment_detail_list->DisplayRecs <= 0 || ($payment_detail->Export <> "" && $payment_detail->ExportAll)) // Display all records
		$payment_detail_list->DisplayRecs = $payment_detail_list->TotalRecs;
	if (!($payment_detail->Export <> "" && $payment_detail->ExportAll))
		$payment_detail_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$payment_detail_list->Recordset = $payment_detail_list->LoadRecordset($payment_detail_list->StartRec-1, $payment_detail_list->DisplayRecs);
?>
<p class="phpmaker ewTitle" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeVIEW") ?><?php echo $payment_detail->TableCaption() ?>
&nbsp;&nbsp;<?php $payment_detail_list->ExportOptions->Render("body"); ?>
</p>
<?php if ($payment_detail->Export == "" && $payment_detail->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(payment_detail_list);" style="text-decoration: none;"><img id="payment_detail_list_SearchImage" src="phpimages/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="payment_detail_list_SearchPanel">
<form name="fpayment_detaillistsrch" id="fpayment_detaillistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="payment_detail">
<div class="ewBasicSearch">
<div id="xsr_1" class="ewCssTableRow">
	<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($payment_detail->getSessionBasicSearchKeyword()) ?>">
	<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
	<a href="<?php echo $payment_detail_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
</div>
<div id="xsr_2" class="ewCssTableRow">
	<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($payment_detail->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($payment_detail->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($payment_detail->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label>
</div>
</div>
</form>
</div>
<?php } ?>
<?php
$payment_detail_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fpayment_detaillist" id="fpayment_detaillist" class="ewForm" action="" method="post">
<input type="hidden" name="t" id="t" value="payment_detail">
<div id="gmp_payment_detail" class="ewGridMiddlePanel">
<?php if ($payment_detail_list->TotalRecs > 0) { ?>
<table cellspacing="0" data-rowhighlightclass="ewTableHighlightRow" data-rowselectclass="ewTableSelectRow" data-roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $payment_detail->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$payment_detail_list->RenderListOptions();

// Render list options (header, left)
$payment_detail_list->ListOptions->Render("header", "left");
?>
<?php if ($payment_detail->subfood_name->Visible) { // subfood_name ?>
	<?php if ($payment_detail->SortUrl($payment_detail->subfood_name) == "") { ?>
		<td><?php echo $payment_detail->subfood_name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->subfood_name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->subfood_name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($payment_detail->subfood_name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->subfood_name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->vidhi_name->Visible) { // vidhi_name ?>
	<?php if ($payment_detail->SortUrl($payment_detail->vidhi_name) == "") { ?>
		<td><?php echo $payment_detail->vidhi_name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->vidhi_name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->vidhi_name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($payment_detail->vidhi_name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->vidhi_name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->user_name->Visible) { // user_name ?>
	<?php if ($payment_detail->SortUrl($payment_detail->user_name) == "") { ?>
		<td><?php echo $payment_detail->user_name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->user_name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->user_name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($payment_detail->user_name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->user_name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->hotel_name->Visible) { // hotel_name ?>
	<?php if ($payment_detail->SortUrl($payment_detail->hotel_name) == "") { ?>
		<td><?php echo $payment_detail->hotel_name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->hotel_name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->hotel_name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($payment_detail->hotel_name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->hotel_name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->hall_name->Visible) { // hall_name ?>
	<?php if ($payment_detail->SortUrl($payment_detail->hall_name) == "") { ?>
		<td><?php echo $payment_detail->hall_name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->hall_name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->hall_name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($payment_detail->hall_name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->hall_name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->type->Visible) { // type ?>
	<?php if ($payment_detail->SortUrl($payment_detail->type) == "") { ?>
		<td><?php echo $payment_detail->type->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->type) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->type->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($payment_detail->type->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->type->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->photographer_name->Visible) { // photographer_name ?>
	<?php if ($payment_detail->SortUrl($payment_detail->photographer_name) == "") { ?>
		<td><?php echo $payment_detail->photographer_name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->photographer_name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->photographer_name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($payment_detail->photographer_name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->photographer_name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->service_name->Visible) { // service_name ?>
	<?php if ($payment_detail->SortUrl($payment_detail->service_name) == "") { ?>
		<td><?php echo $payment_detail->service_name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->service_name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->service_name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($payment_detail->service_name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->service_name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->date->Visible) { // date ?>
	<?php if ($payment_detail->SortUrl($payment_detail->date) == "") { ?>
		<td><?php echo $payment_detail->date->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->date) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->date->FldCaption() ?></td><td style="width: 10px;"><?php if ($payment_detail->date->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->date->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->total->Visible) { // total ?>
	<?php if ($payment_detail->SortUrl($payment_detail->total) == "") { ?>
		<td><?php echo $payment_detail->total->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->total) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->total->FldCaption() ?></td><td style="width: 10px;"><?php if ($payment_detail->total->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->total->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($payment_detail->payment_id->Visible) { // payment_id ?>
	<?php if ($payment_detail->SortUrl($payment_detail->payment_id) == "") { ?>
		<td><?php echo $payment_detail->payment_id->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $payment_detail->SortUrl($payment_detail->payment_id) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $payment_detail->payment_id->FldCaption() ?></td><td style="width: 10px;"><?php if ($payment_detail->payment_id->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($payment_detail->payment_id->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$payment_detail_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($payment_detail->ExportAll && $payment_detail->Export <> "") {
	$payment_detail_list->StopRec = $payment_detail_list->TotalRecs;
} else {

	// Set the last record to display
	if ($payment_detail_list->TotalRecs > $payment_detail_list->StartRec + $payment_detail_list->DisplayRecs - 1)
		$payment_detail_list->StopRec = $payment_detail_list->StartRec + $payment_detail_list->DisplayRecs - 1;
	else
		$payment_detail_list->StopRec = $payment_detail_list->TotalRecs;
}
$payment_detail_list->RecCnt = $payment_detail_list->StartRec - 1;
if ($payment_detail_list->Recordset && !$payment_detail_list->Recordset->EOF) {
	$payment_detail_list->Recordset->MoveFirst();
	if (!$bSelectLimit && $payment_detail_list->StartRec > 1)
		$payment_detail_list->Recordset->Move($payment_detail_list->StartRec - 1);
} elseif (!$payment_detail->AllowAddDeleteRow && $payment_detail_list->StopRec == 0) {
	$payment_detail_list->StopRec = $payment_detail->GridAddRowCount;
}

// Initialize aggregate
$payment_detail->RowType = EW_ROWTYPE_AGGREGATEINIT;
$payment_detail->ResetAttrs();
$payment_detail_list->RenderRow();
$payment_detail_list->RowCnt = 0;
while ($payment_detail_list->RecCnt < $payment_detail_list->StopRec) {
	$payment_detail_list->RecCnt++;
	if (intval($payment_detail_list->RecCnt) >= intval($payment_detail_list->StartRec)) {
		$payment_detail_list->RowCnt++;

		// Set up key count
		$payment_detail_list->KeyCount = $payment_detail_list->RowIndex;

		// Init row class and style
		$payment_detail->ResetAttrs();
		$payment_detail->CssClass = "";
		$payment_detail->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
		if (!empty($payment_detail_list->RowIndex))
			$payment_detail->RowAttrs = array_merge($payment_detail->RowAttrs, array('data-rowindex'=>$payment_detail_list->RowIndex, 'id'=>'r' . $payment_detail_list->RowIndex . '_payment_detail'));
		if ($payment_detail->CurrentAction == "gridadd") {
			$payment_detail_list->LoadDefaultValues(); // Load default values
		} else {
			$payment_detail_list->LoadRowValues($payment_detail_list->Recordset); // Load row values
		}
		$payment_detail->RowType = EW_ROWTYPE_VIEW; // Render view

		// Render row
		$payment_detail_list->RenderRow();

		// Render list options
		$payment_detail_list->RenderListOptions();
?>
	<tr<?php echo $payment_detail->RowAttributes() ?>>
<?php

// Render list options (body, left)
$payment_detail_list->ListOptions->Render("body", "left");
?>
	<?php if ($payment_detail->subfood_name->Visible) { // subfood_name ?>
		<td<?php echo $payment_detail->subfood_name->CellAttributes() ?>>
<div<?php echo $payment_detail->subfood_name->ViewAttributes() ?>><?php echo $payment_detail->subfood_name->ListViewValue() ?></div>
<a name="<?php echo $payment_detail_list->PageObjName . "_row_" . $payment_detail_list->RowCnt ?>" id="<?php echo $payment_detail_list->PageObjName . "_row_" . $payment_detail_list->RowCnt ?>"></a></td>
	<?php } ?>
	<?php if ($payment_detail->vidhi_name->Visible) { // vidhi_name ?>
		<td<?php echo $payment_detail->vidhi_name->CellAttributes() ?>>
<div<?php echo $payment_detail->vidhi_name->ViewAttributes() ?>><?php echo $payment_detail->vidhi_name->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($payment_detail->user_name->Visible) { // user_name ?>
		<td<?php echo $payment_detail->user_name->CellAttributes() ?>>
<div<?php echo $payment_detail->user_name->ViewAttributes() ?>><?php echo $payment_detail->user_name->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($payment_detail->hotel_name->Visible) { // hotel_name ?>
		<td<?php echo $payment_detail->hotel_name->CellAttributes() ?>>
<div<?php echo $payment_detail->hotel_name->ViewAttributes() ?>><?php echo $payment_detail->hotel_name->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($payment_detail->hall_name->Visible) { // hall_name ?>
		<td<?php echo $payment_detail->hall_name->CellAttributes() ?>>
<div<?php echo $payment_detail->hall_name->ViewAttributes() ?>><?php echo $payment_detail->hall_name->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($payment_detail->type->Visible) { // type ?>
		<td<?php echo $payment_detail->type->CellAttributes() ?>>
<div<?php echo $payment_detail->type->ViewAttributes() ?>><?php echo $payment_detail->type->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($payment_detail->photographer_name->Visible) { // photographer_name ?>
		<td<?php echo $payment_detail->photographer_name->CellAttributes() ?>>
<div<?php echo $payment_detail->photographer_name->ViewAttributes() ?>><?php echo $payment_detail->photographer_name->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($payment_detail->service_name->Visible) { // service_name ?>
		<td<?php echo $payment_detail->service_name->CellAttributes() ?>>
<div<?php echo $payment_detail->service_name->ViewAttributes() ?>><?php echo $payment_detail->service_name->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($payment_detail->date->Visible) { // date ?>
		<td<?php echo $payment_detail->date->CellAttributes() ?>>
<div<?php echo $payment_detail->date->ViewAttributes() ?>><?php echo $payment_detail->date->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($payment_detail->total->Visible) { // total ?>
		<td<?php echo $payment_detail->total->CellAttributes() ?>>
<div<?php echo $payment_detail->total->ViewAttributes() ?>><?php echo $payment_detail->total->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($payment_detail->payment_id->Visible) { // payment_id ?>
		<td<?php echo $payment_detail->payment_id->CellAttributes() ?>>
<div<?php echo $payment_detail->payment_id->ViewAttributes() ?>><?php echo $payment_detail->payment_id->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$payment_detail_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($payment_detail->CurrentAction <> "gridadd")
		$payment_detail_list->Recordset->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($payment_detail_list->Recordset)
	$payment_detail_list->Recordset->Close();
?>
<?php if ($payment_detail->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($payment_detail->CurrentAction <> "gridadd" && $payment_detail->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($payment_detail_list->Pager)) $payment_detail_list->Pager = new cPrevNextPager($payment_detail_list->StartRec, $payment_detail_list->DisplayRecs, $payment_detail_list->TotalRecs) ?>
<?php if ($payment_detail_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($payment_detail_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $payment_detail_list->PageUrl() ?>start=<?php echo $payment_detail_list->Pager->FirstButton->Start ?>"><img src="phpimages/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phpimages/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($payment_detail_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $payment_detail_list->PageUrl() ?>start=<?php echo $payment_detail_list->Pager->PrevButton->Start ?>"><img src="phpimages/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phpimages/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $payment_detail_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($payment_detail_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $payment_detail_list->PageUrl() ?>start=<?php echo $payment_detail_list->Pager->NextButton->Start ?>"><img src="phpimages/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phpimages/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($payment_detail_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $payment_detail_list->PageUrl() ?>start=<?php echo $payment_detail_list->Pager->LastButton->Start ?>"><img src="phpimages/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phpimages/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $payment_detail_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $payment_detail_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $payment_detail_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $payment_detail_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($payment_detail_list->SearchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
	</tr>
</table>
</form>
<?php } ?>
<span class="phpmaker">
</span>
</div>
<?php } ?>
</td></tr></table>
<?php if ($payment_detail->Export == "" && $payment_detail->CurrentAction == "") { ?>
<?php } ?>
<?php
$payment_detail_list->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php if ($payment_detail->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include_once "footer.php" ?>
<?php
$payment_detail_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cpayment_detail_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'payment_detail';

	// Page object name
	var $PageObjName = 'payment_detail_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $payment_detail;
		if ($payment_detail->UseTokenInUrl) $PageUrl .= "t=" . $payment_detail->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;
	var $ExportPdfUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_MESSAGE], $v);
	}

	function getFailureMessage() {
		return @$_SESSION[EW_SESSION_FAILURE_MESSAGE];
	}

	function setFailureMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_FAILURE_MESSAGE], $v);
	}

	function getSuccessMessage() {
		return @$_SESSION[EW_SESSION_SUCCESS_MESSAGE];
	}

	function setSuccessMessage($v) {
		ew_AddMessage($_SESSION[EW_SESSION_SUCCESS_MESSAGE], $v);
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage, "");
		if ($sMessage <> "") { // Message in Session, display
			echo "<p class=\"ewMessage\">" . $sMessage . "</p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}

		// Success message
		$sSuccessMessage = $this->getSuccessMessage();
		$this->Message_Showing($sSuccessMessage, "success");
		if ($sSuccessMessage <> "") { // Message in Session, display
			echo "<p class=\"ewSuccessMessage\">" . $sSuccessMessage . "</p>";
			$_SESSION[EW_SESSION_SUCCESS_MESSAGE] = ""; // Clear message in Session
		}

		// Failure message
		$sErrorMessage = $this->getFailureMessage();
		$this->Message_Showing($sErrorMessage, "failure");
		if ($sErrorMessage <> "") { // Message in Session, display
			echo "<p class=\"ewErrorMessage\">" . $sErrorMessage . "</p>";
			$_SESSION[EW_SESSION_FAILURE_MESSAGE] = ""; // Clear message in Session
		}
	}
	var $PageHeader;
	var $PageFooter;

	// Show Page Header
	function ShowPageHeader() {
		$sHeader = $this->PageHeader;
		$this->Page_DataRendering($sHeader);
		if ($sHeader <> "") { // Header exists, display
			echo "<p class=\"phpmaker\">" . $sHeader . "</p>";
		}
	}

	// Show Page Footer
	function ShowPageFooter() {
		$sFooter = $this->PageFooter;
		$this->Page_DataRendered($sFooter);
		if ($sFooter <> "") { // Fotoer exists, display
			echo "<p class=\"phpmaker\">" . $sFooter . "</p>";
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $payment_detail;
		if ($payment_detail->UseTokenInUrl) {
			if ($objForm)
				return ($payment_detail->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($payment_detail->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cpayment_detail_list() {
		global $conn, $Language;

		// Language object
		if (!isset($Language)) $Language = new cLanguage();

		// Table object (payment_detail)
		if (!isset($GLOBALS["payment_detail"])) {
			$GLOBALS["payment_detail"] = new cpayment_detail();
			$GLOBALS["Table"] =& $GLOBALS["payment_detail"];
		}

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->ExportPdfUrl = $this->PageUrl() . "export=pdf";
		$this->AddUrl = "payment_detailadd.php";
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "payment_detaildelete.php";
		$this->MultiUpdateUrl = "payment_detailupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'payment_detail', TRUE);

		// Start timer
		if (!isset($GLOBALS["gTimer"])) $GLOBALS["gTimer"] = new cTimer();

		// Open connection
		if (!isset($conn)) $conn = ew_Connect();

		// List options
		$this->ListOptions = new cListOptions();

		// Export options
		$this->ExportOptions = new cListOptions();
		$this->ExportOptions->Tag = "span";
		$this->ExportOptions->Separator = "&nbsp;&nbsp;";
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $payment_detail;

		// Get grid add count
		$gridaddcnt = @$_GET[EW_TABLE_GRID_ADD_ROW_COUNT];
		if (is_numeric($gridaddcnt) && $gridaddcnt > 0)
			$payment_detail->GridAddRowCount = $gridaddcnt;

		// Set up list options
		$this->SetupListOptions();

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}

	// Class variables
	var $ListOptions; // List options
	var $ExportOptions; // Export options
	var $DisplayRecs = 20;
	var $StartRec;
	var $StopRec;
	var $TotalRecs = 0;
	var $RecRange = 10;
	var $SearchWhere = ""; // Search WHERE clause
	var $RecCnt = 0; // Record count
	var $EditRowCnt;
	var $RowCnt;
	var $RowIndex = 0; // Row index
	var $KeyCount = 0; // Key count
	var $RowAction = ""; // Row action
	var $RecPerRow = 0;
	var $ColCnt = 0;
	var $DbMasterFilter = ""; // Master filter
	var $DbDetailFilter = ""; // Detail filter
	var $MasterRecordExists;	
	var $MultiSelectKey;
	var $RestoreSearch;
	var $Recordset;
	var $OldRecordset;

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $gsSearchError, $Security, $payment_detail;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";
		if ($this->IsPageRequest()) { // Validate request

			// Handle reset command
			$this->ResetCmd();

			// Hide all options
			if ($payment_detail->Export <> "" ||
				$payment_detail->CurrentAction == "gridadd" ||
				$payment_detail->CurrentAction == "gridedit") {
				$this->ListOptions->HideAllOptions();
				$this->ExportOptions->HideAllOptions();
			}

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$payment_detail->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($payment_detail->getRecordsPerPage() <> "") {
			$this->DisplayRecs = $payment_detail->getRecordsPerPage(); // Restore from Session
		} else {
			$this->DisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Build search criteria
		ew_AddFilter($this->SearchWhere, $sSrchAdvanced);
		ew_AddFilter($this->SearchWhere, $sSrchBasic);

		// Call Recordset_Searching event
		$payment_detail->Recordset_Searching($this->SearchWhere);

		// Save search criteria
		if ($this->SearchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$payment_detail->setSearchWhere($this->SearchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->StartRec = 1; // Reset start record counter
				$payment_detail->setStartRecordNumber($this->StartRec);
			}
		} else {
			$this->SearchWhere = $payment_detail->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		ew_AddFilter($sFilter, $this->DbDetailFilter);
		ew_AddFilter($sFilter, $this->SearchWhere);

		// Set up filter in session
		$payment_detail->setSessionWhere($sFilter);
		$payment_detail->CurrentFilter = "";
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $payment_detail;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $payment_detail->subfood_name, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $payment_detail->vidhi_name, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $payment_detail->user_name, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $payment_detail->hotel_name, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $payment_detail->hall_name, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $payment_detail->type, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $payment_detail->photographer_name, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $payment_detail->service_name, $Keyword);
		return $sWhere;
	}

	// Build basic search SQL
	function BuildBasicSearchSql(&$Where, &$Fld, $Keyword) {
		$sFldExpression = ($Fld->FldVirtualExpression <> "") ? $Fld->FldVirtualExpression : $Fld->FldExpression;
		$lFldDataType = ($Fld->FldIsVirtual) ? EW_DATATYPE_STRING : $Fld->FldDataType;
		if ($lFldDataType == EW_DATATYPE_NUMBER) {
			$sWrk = $sFldExpression . " = " . ew_QuotedValue($Keyword, $lFldDataType);
		} else {
			$sWrk = $sFldExpression . ew_Like(ew_QuotedValue("%" . $Keyword . "%", $lFldDataType));
		}
		if ($Where <> "") $Where .= " OR ";
		$Where .= $sWrk;
	}

	// Return basic search WHERE clause based on search keyword and type
	function BasicSearchWhere() {
		global $Security, $payment_detail;
		$sSearchStr = "";
		$sSearchKeyword = $payment_detail->BasicSearchKeyword;
		$sSearchType = $payment_detail->BasicSearchType;
		if ($sSearchKeyword <> "") {
			$sSearch = trim($sSearchKeyword);
			if ($sSearchType <> "") {
				while (strpos($sSearch, "  ") !== FALSE)
					$sSearch = str_replace("  ", " ", $sSearch);
				$arKeyword = explode(" ", trim($sSearch));
				foreach ($arKeyword as $sKeyword) {
					if ($sSearchStr <> "") $sSearchStr .= " " . $sSearchType . " ";
					$sSearchStr .= "(" . $this->BasicSearchSQL($sKeyword) . ")";
				}
			} else {
				$sSearchStr = $this->BasicSearchSQL($sSearch);
			}
		}
		if ($sSearchKeyword <> "") {
			$payment_detail->setSessionBasicSearchKeyword($sSearchKeyword);
			$payment_detail->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $payment_detail;

		// Clear search WHERE clause
		$this->SearchWhere = "";
		$payment_detail->setSearchWhere($this->SearchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $payment_detail;
		$payment_detail->setSessionBasicSearchKeyword("");
		$payment_detail->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $payment_detail;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$payment_detail->BasicSearchKeyword = $payment_detail->getSessionBasicSearchKeyword();
			$payment_detail->BasicSearchType = $payment_detail->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $payment_detail;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$payment_detail->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$payment_detail->CurrentOrderType = @$_GET["ordertype"];
			$payment_detail->UpdateSort($payment_detail->subfood_name); // subfood_name
			$payment_detail->UpdateSort($payment_detail->vidhi_name); // vidhi_name
			$payment_detail->UpdateSort($payment_detail->user_name); // user_name
			$payment_detail->UpdateSort($payment_detail->hotel_name); // hotel_name
			$payment_detail->UpdateSort($payment_detail->hall_name); // hall_name
			$payment_detail->UpdateSort($payment_detail->type); // type
			$payment_detail->UpdateSort($payment_detail->photographer_name); // photographer_name
			$payment_detail->UpdateSort($payment_detail->service_name); // service_name
			$payment_detail->UpdateSort($payment_detail->date); // date
			$payment_detail->UpdateSort($payment_detail->total); // total
			$payment_detail->UpdateSort($payment_detail->payment_id); // payment_id
			$payment_detail->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $payment_detail;
		$sOrderBy = $payment_detail->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($payment_detail->SqlOrderBy() <> "") {
				$sOrderBy = $payment_detail->SqlOrderBy();
				$payment_detail->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $payment_detail;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$payment_detail->setSessionOrderBy($sOrderBy);
				$payment_detail->subfood_name->setSort("");
				$payment_detail->vidhi_name->setSort("");
				$payment_detail->user_name->setSort("");
				$payment_detail->hotel_name->setSort("");
				$payment_detail->hall_name->setSort("");
				$payment_detail->type->setSort("");
				$payment_detail->photographer_name->setSort("");
				$payment_detail->service_name->setSort("");
				$payment_detail->date->setSort("");
				$payment_detail->total->setSort("");
				$payment_detail->payment_id->setSort("");
			}

			// Reset start position
			$this->StartRec = 1;
			$payment_detail->setStartRecordNumber($this->StartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $Language, $payment_detail;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $payment_detail, $objForm;
		$this->ListOptions->LoadDefault();
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $payment_detail;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $payment_detail;
		if ($this->DisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->StartRec = $_GET[EW_TABLE_START_REC];
				$payment_detail->setStartRecordNumber($this->StartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$PageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($PageNo)) {
					$this->StartRec = ($PageNo-1)*$this->DisplayRecs+1;
					if ($this->StartRec <= 0) {
						$this->StartRec = 1;
					} elseif ($this->StartRec >= intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1) {
						$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1;
					}
					$payment_detail->setStartRecordNumber($this->StartRec);
				}
			}
		}
		$this->StartRec = $payment_detail->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->StartRec) || $this->StartRec == "") { // Avoid invalid start record counter
			$this->StartRec = 1; // Reset start record counter
			$payment_detail->setStartRecordNumber($this->StartRec);
		} elseif (intval($this->StartRec) > intval($this->TotalRecs)) { // Avoid starting record > total records
			$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to last page first record
			$payment_detail->setStartRecordNumber($this->StartRec);
		} elseif (($this->StartRec-1) % $this->DisplayRecs <> 0) {
			$this->StartRec = intval(($this->StartRec-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to page boundary
			$payment_detail->setStartRecordNumber($this->StartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $payment_detail;
		$payment_detail->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$payment_detail->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $payment_detail;

		// Call Recordset Selecting event
		$payment_detail->Recordset_Selecting($payment_detail->CurrentFilter);

		// Load List page SQL
		$sSql = $payment_detail->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $rowcnt OFFSET $offset";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$payment_detail->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $payment_detail;
		$sFilter = $payment_detail->KeyFilter();

		// Call Row Selecting event
		$payment_detail->Row_Selecting($sFilter);

		// Load SQL based on filter
		$payment_detail->CurrentFilter = $sFilter;
		$sSql = $payment_detail->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$row = $rs->fields;
			$payment_detail->Row_Selected($row);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $payment_detail;
		if (!$rs || $rs->EOF) return;
		$payment_detail->subfood_name->setDbValue($rs->fields('subfood_name'));
		$payment_detail->vidhi_name->setDbValue($rs->fields('vidhi_name'));
		$payment_detail->user_name->setDbValue($rs->fields('user_name'));
		$payment_detail->hotel_name->setDbValue($rs->fields('hotel_name'));
		$payment_detail->hall_name->setDbValue($rs->fields('hall_name'));
		$payment_detail->type->setDbValue($rs->fields('type'));
		$payment_detail->photographer_name->setDbValue($rs->fields('photographer_name'));
		$payment_detail->service_name->setDbValue($rs->fields('service_name'));
		$payment_detail->date->setDbValue($rs->fields('date'));
		$payment_detail->total->setDbValue($rs->fields('total'));
		$payment_detail->payment_id->setDbValue($rs->fields('payment_id'));
	}

	// Load old record
	function LoadOldRecord() {
		global $payment_detail;

		// Load key values from Session
		$bValidKey = TRUE;
		if (strval($payment_detail->getKey("payment_id")) <> "")
			$payment_detail->payment_id->CurrentValue = $payment_detail->getKey("payment_id"); // payment_id
		else
			$bValidKey = FALSE;

		// Load old recordset
		if ($bValidKey) {
			$payment_detail->CurrentFilter = $payment_detail->KeyFilter();
			$sSql = $payment_detail->SQL();
			$this->OldRecordset = ew_LoadRecordset($sSql);
			$this->LoadRowValues($this->OldRecordset); // Load row values
		}
		return TRUE;
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $payment_detail;

		// Initialize URLs
		$this->ViewUrl = $payment_detail->ViewUrl();
		$this->EditUrl = $payment_detail->EditUrl();
		$this->InlineEditUrl = $payment_detail->InlineEditUrl();
		$this->CopyUrl = $payment_detail->CopyUrl();
		$this->InlineCopyUrl = $payment_detail->InlineCopyUrl();
		$this->DeleteUrl = $payment_detail->DeleteUrl();

		// Call Row_Rendering event
		$payment_detail->Row_Rendering();

		// Common render codes for all row types
		// subfood_name
		// vidhi_name
		// user_name
		// hotel_name
		// hall_name
		// type
		// photographer_name
		// service_name
		// date
		// total
		// payment_id

		if ($payment_detail->RowType == EW_ROWTYPE_VIEW) { // View row

			// subfood_name
			$payment_detail->subfood_name->ViewValue = $payment_detail->subfood_name->CurrentValue;
			$payment_detail->subfood_name->ViewCustomAttributes = "";

			// vidhi_name
			$payment_detail->vidhi_name->ViewValue = $payment_detail->vidhi_name->CurrentValue;
			$payment_detail->vidhi_name->ViewCustomAttributes = "";

			// user_name
			$payment_detail->user_name->ViewValue = $payment_detail->user_name->CurrentValue;
			$payment_detail->user_name->ViewCustomAttributes = "";

			// hotel_name
			$payment_detail->hotel_name->ViewValue = $payment_detail->hotel_name->CurrentValue;
			$payment_detail->hotel_name->ViewCustomAttributes = "";

			// hall_name
			$payment_detail->hall_name->ViewValue = $payment_detail->hall_name->CurrentValue;
			$payment_detail->hall_name->ViewCustomAttributes = "";

			// type
			$payment_detail->type->ViewValue = $payment_detail->type->CurrentValue;
			$payment_detail->type->ViewCustomAttributes = "";

			// photographer_name
			$payment_detail->photographer_name->ViewValue = $payment_detail->photographer_name->CurrentValue;
			$payment_detail->photographer_name->ViewCustomAttributes = "";

			// service_name
			$payment_detail->service_name->ViewValue = $payment_detail->service_name->CurrentValue;
			$payment_detail->service_name->ViewCustomAttributes = "";

			// date
			$payment_detail->date->ViewValue = $payment_detail->date->CurrentValue;
			$payment_detail->date->ViewValue = ew_FormatDateTime($payment_detail->date->ViewValue, 5);
			$payment_detail->date->ViewCustomAttributes = "";

			// total
			$payment_detail->total->ViewValue = $payment_detail->total->CurrentValue;
			$payment_detail->total->ViewCustomAttributes = "";

			// payment_id
			$payment_detail->payment_id->ViewValue = $payment_detail->payment_id->CurrentValue;
			$payment_detail->payment_id->ViewCustomAttributes = "";

			// subfood_name
			$payment_detail->subfood_name->LinkCustomAttributes = "";
			$payment_detail->subfood_name->HrefValue = "";
			$payment_detail->subfood_name->TooltipValue = "";

			// vidhi_name
			$payment_detail->vidhi_name->LinkCustomAttributes = "";
			$payment_detail->vidhi_name->HrefValue = "";
			$payment_detail->vidhi_name->TooltipValue = "";

			// user_name
			$payment_detail->user_name->LinkCustomAttributes = "";
			$payment_detail->user_name->HrefValue = "";
			$payment_detail->user_name->TooltipValue = "";

			// hotel_name
			$payment_detail->hotel_name->LinkCustomAttributes = "";
			$payment_detail->hotel_name->HrefValue = "";
			$payment_detail->hotel_name->TooltipValue = "";

			// hall_name
			$payment_detail->hall_name->LinkCustomAttributes = "";
			$payment_detail->hall_name->HrefValue = "";
			$payment_detail->hall_name->TooltipValue = "";

			// type
			$payment_detail->type->LinkCustomAttributes = "";
			$payment_detail->type->HrefValue = "";
			$payment_detail->type->TooltipValue = "";

			// photographer_name
			$payment_detail->photographer_name->LinkCustomAttributes = "";
			$payment_detail->photographer_name->HrefValue = "";
			$payment_detail->photographer_name->TooltipValue = "";

			// service_name
			$payment_detail->service_name->LinkCustomAttributes = "";
			$payment_detail->service_name->HrefValue = "";
			$payment_detail->service_name->TooltipValue = "";

			// date
			$payment_detail->date->LinkCustomAttributes = "";
			$payment_detail->date->HrefValue = "";
			$payment_detail->date->TooltipValue = "";

			// total
			$payment_detail->total->LinkCustomAttributes = "";
			$payment_detail->total->HrefValue = "";
			$payment_detail->total->TooltipValue = "";

			// payment_id
			$payment_detail->payment_id->LinkCustomAttributes = "";
			$payment_detail->payment_id->HrefValue = "";
			$payment_detail->payment_id->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($payment_detail->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$payment_detail->Row_Rendered();
	}

	// PDF Export
	function ExportPDF($html) {
		echo($html);
		ew_DeleteTmpImages();
		exit();
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	// $type = ''|'success'|'failure'
	function Message_Showing(&$msg, $type) {

		// Example:
		//if ($type == 'success') $msg = "your success message";

	}

	// Page Data Rendering event
	function Page_DataRendering(&$header) {

		// Example:
		//$header = "your header";

	}

	// Page Data Rendered event
	function Page_DataRendered(&$footer) {

		// Example:
		//$footer = "your footer";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}

	// ListOptions Load event
	function ListOptions_Load() {

		// Example:
		//$opt =& $this->ListOptions->Add("new");
		//$opt->Header = "xxx";
		//$opt->OnLeft = TRUE; // Link on left
		//$opt->MoveTo(0); // Move to first column

	}

	// ListOptions Rendered event
	function ListOptions_Rendered() {

		// Example: 
		//$this->ListOptions->Items["new"]->Body = "xxx";

	}
}
?>
