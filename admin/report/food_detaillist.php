<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg8.php" ?>
<?php include_once "ewmysql8.php" ?>
<?php include_once "phpfn8.php" ?>
<?php include_once "food_detailinfo.php" ?>
<?php include_once "userfn8.php" ?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
$food_detail_list = new cfood_detail_list();
$Page =& $food_detail_list;

// Page init
$food_detail_list->Page_Init();

// Page main
$food_detail_list->Page_Main();
?>
<?php include_once "header.php" ?>
<?php if ($food_detail->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var food_detail_list = new ew_Page("food_detail_list");

// page properties
food_detail_list.PageID = "list"; // page ID
food_detail_list.FormID = "ffood_detaillist"; // form ID
var EW_PAGE_ID = food_detail_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
food_detail_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
food_detail_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
food_detail_list.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<link href="../css/style.css" rel="stylesheet">
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
//-->

</script>
<?php } ?>
<?php if (($food_detail->Export == "") || (EW_EXPORT_MASTER_RECORD && $food_detail->Export == "print")) { ?>
<?php } ?>
<?php $food_detail_list->ShowPageHeader(); ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$food_detail_list->TotalRecs = $food_detail->SelectRecordCount();
	} else {
		if ($food_detail_list->Recordset = $food_detail_list->LoadRecordset())
			$food_detail_list->TotalRecs = $food_detail_list->Recordset->RecordCount();
	}
	$food_detail_list->StartRec = 1;
	if ($food_detail_list->DisplayRecs <= 0 || ($food_detail->Export <> "" && $food_detail->ExportAll)) // Display all records
		$food_detail_list->DisplayRecs = $food_detail_list->TotalRecs;
	if (!($food_detail->Export <> "" && $food_detail->ExportAll))
		$food_detail_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$food_detail_list->Recordset = $food_detail_list->LoadRecordset($food_detail_list->StartRec-1, $food_detail_list->DisplayRecs);
?>
<p class="phpmaker ewTitle" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeVIEW") ?><?php echo $food_detail->TableCaption() ?>
&nbsp;&nbsp;<?php $food_detail_list->ExportOptions->Render("body"); ?>
</p>
<?php if ($food_detail->Export == "" && $food_detail->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(food_detail_list);" style="text-decoration: none;"><img id="food_detail_list_SearchImage" src="phpimages/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="food_detail_list_SearchPanel">
<form name="ffood_detaillistsrch" id="ffood_detaillistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="food_detail">
<div class="ewBasicSearch">
<div id="xsr_1" class="ewCssTableRow">
	<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($food_detail->getSessionBasicSearchKeyword()) ?>">
	<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
	<a href="<?php echo $food_detail_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
</div>
<div id="xsr_2" class="ewCssTableRow">
	<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($food_detail->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($food_detail->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($food_detail->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label>
</div>
</div>
</form>
</div>
<?php } ?>
<?php
$food_detail_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="ffood_detaillist" id="ffood_detaillist" class="ewForm" action="" method="post">
<input type="hidden" name="t" id="t" value="food_detail">
<div id="gmp_food_detail" class="ewGridMiddlePanel">
<?php if ($food_detail_list->TotalRecs > 0) { ?>
<table cellspacing="0" data-rowhighlightclass="ewTableHighlightRow" data-rowselectclass="ewTableSelectRow" data-roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $food_detail->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$food_detail_list->RenderListOptions();

// Render list options (header, left)
$food_detail_list->ListOptions->Render("header", "left");
?>
<?php if ($food_detail->user_name->Visible) { // user_name ?>
	<?php if ($food_detail->SortUrl($food_detail->user_name) == "") { ?>
		<td><?php echo $food_detail->user_name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $food_detail->SortUrl($food_detail->user_name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $food_detail->user_name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($food_detail->user_name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($food_detail->user_name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($food_detail->subfood_name->Visible) { // subfood_name ?>
	<?php if ($food_detail->SortUrl($food_detail->subfood_name) == "") { ?>
		<td><?php echo $food_detail->subfood_name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $food_detail->SortUrl($food_detail->subfood_name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $food_detail->subfood_name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($food_detail->subfood_name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($food_detail->subfood_name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($food_detail->no_of_persons->Visible) { // no_of_persons ?>
	<?php if ($food_detail->SortUrl($food_detail->no_of_persons) == "") { ?>
		<td><?php echo $food_detail->no_of_persons->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $food_detail->SortUrl($food_detail->no_of_persons) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $food_detail->no_of_persons->FldCaption() ?></td><td style="width: 10px;"><?php if ($food_detail->no_of_persons->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($food_detail->no_of_persons->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($food_detail->price->Visible) { // price ?>
	<?php if ($food_detail->SortUrl($food_detail->price) == "") { ?>
		<td><?php echo $food_detail->price->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $food_detail->SortUrl($food_detail->price) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $food_detail->price->FldCaption() ?></td><td style="width: 10px;"><?php if ($food_detail->price->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($food_detail->price->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($food_detail->date->Visible) { // date ?>
	<?php if ($food_detail->SortUrl($food_detail->date) == "") { ?>
		<td><?php echo $food_detail->date->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $food_detail->SortUrl($food_detail->date) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $food_detail->date->FldCaption() ?></td><td style="width: 10px;"><?php if ($food_detail->date->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($food_detail->date->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$food_detail_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($food_detail->ExportAll && $food_detail->Export <> "") {
	$food_detail_list->StopRec = $food_detail_list->TotalRecs;
} else {

	// Set the last record to display
	if ($food_detail_list->TotalRecs > $food_detail_list->StartRec + $food_detail_list->DisplayRecs - 1)
		$food_detail_list->StopRec = $food_detail_list->StartRec + $food_detail_list->DisplayRecs - 1;
	else
		$food_detail_list->StopRec = $food_detail_list->TotalRecs;
}
$food_detail_list->RecCnt = $food_detail_list->StartRec - 1;
if ($food_detail_list->Recordset && !$food_detail_list->Recordset->EOF) {
	$food_detail_list->Recordset->MoveFirst();
	if (!$bSelectLimit && $food_detail_list->StartRec > 1)
		$food_detail_list->Recordset->Move($food_detail_list->StartRec - 1);
} elseif (!$food_detail->AllowAddDeleteRow && $food_detail_list->StopRec == 0) {
	$food_detail_list->StopRec = $food_detail->GridAddRowCount;
}

// Initialize aggregate
$food_detail->RowType = EW_ROWTYPE_AGGREGATEINIT;
$food_detail->ResetAttrs();
$food_detail_list->RenderRow();
$food_detail_list->RowCnt = 0;
while ($food_detail_list->RecCnt < $food_detail_list->StopRec) {
	$food_detail_list->RecCnt++;
	if (intval($food_detail_list->RecCnt) >= intval($food_detail_list->StartRec)) {
		$food_detail_list->RowCnt++;

		// Set up key count
		$food_detail_list->KeyCount = $food_detail_list->RowIndex;

		// Init row class and style
		$food_detail->ResetAttrs();
		$food_detail->CssClass = "";
		$food_detail->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
		if (!empty($food_detail_list->RowIndex))
			$food_detail->RowAttrs = array_merge($food_detail->RowAttrs, array('data-rowindex'=>$food_detail_list->RowIndex, 'id'=>'r' . $food_detail_list->RowIndex . '_food_detail'));
		if ($food_detail->CurrentAction == "gridadd") {
			$food_detail_list->LoadDefaultValues(); // Load default values
		} else {
			$food_detail_list->LoadRowValues($food_detail_list->Recordset); // Load row values
		}
		$food_detail->RowType = EW_ROWTYPE_VIEW; // Render view

		// Render row
		$food_detail_list->RenderRow();

		// Render list options
		$food_detail_list->RenderListOptions();
?>
	<tr<?php echo $food_detail->RowAttributes() ?>>
<?php

// Render list options (body, left)
$food_detail_list->ListOptions->Render("body", "left");
?>
	<?php if ($food_detail->user_name->Visible) { // user_name ?>
		<td<?php echo $food_detail->user_name->CellAttributes() ?>>
<div<?php echo $food_detail->user_name->ViewAttributes() ?>><?php echo $food_detail->user_name->ListViewValue() ?></div>
<a name="<?php echo $food_detail_list->PageObjName . "_row_" . $food_detail_list->RowCnt ?>" id="<?php echo $food_detail_list->PageObjName . "_row_" . $food_detail_list->RowCnt ?>"></a></td>
	<?php } ?>
	<?php if ($food_detail->subfood_name->Visible) { // subfood_name ?>
		<td<?php echo $food_detail->subfood_name->CellAttributes() ?>>
<div<?php echo $food_detail->subfood_name->ViewAttributes() ?>><?php echo $food_detail->subfood_name->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($food_detail->no_of_persons->Visible) { // no_of_persons ?>
		<td<?php echo $food_detail->no_of_persons->CellAttributes() ?>>
<div<?php echo $food_detail->no_of_persons->ViewAttributes() ?>><?php echo $food_detail->no_of_persons->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($food_detail->price->Visible) { // price ?>
		<td<?php echo $food_detail->price->CellAttributes() ?>>
<div<?php echo $food_detail->price->ViewAttributes() ?>><?php echo $food_detail->price->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($food_detail->date->Visible) { // date ?>
		<td<?php echo $food_detail->date->CellAttributes() ?>>
<div<?php echo $food_detail->date->ViewAttributes() ?>><?php echo $food_detail->date->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$food_detail_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($food_detail->CurrentAction <> "gridadd")
		$food_detail_list->Recordset->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($food_detail_list->Recordset)
	$food_detail_list->Recordset->Close();
?>
<?php if ($food_detail->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($food_detail->CurrentAction <> "gridadd" && $food_detail->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($food_detail_list->Pager)) $food_detail_list->Pager = new cPrevNextPager($food_detail_list->StartRec, $food_detail_list->DisplayRecs, $food_detail_list->TotalRecs) ?>
<?php if ($food_detail_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($food_detail_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $food_detail_list->PageUrl() ?>start=<?php echo $food_detail_list->Pager->FirstButton->Start ?>"><img src="phpimages/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phpimages/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($food_detail_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $food_detail_list->PageUrl() ?>start=<?php echo $food_detail_list->Pager->PrevButton->Start ?>"><img src="phpimages/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phpimages/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $food_detail_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($food_detail_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $food_detail_list->PageUrl() ?>start=<?php echo $food_detail_list->Pager->NextButton->Start ?>"><img src="phpimages/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phpimages/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($food_detail_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $food_detail_list->PageUrl() ?>start=<?php echo $food_detail_list->Pager->LastButton->Start ?>"><img src="phpimages/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phpimages/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $food_detail_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $food_detail_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $food_detail_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $food_detail_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($food_detail_list->SearchWhere == "0=101") { ?>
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
<?php if ($food_detail->Export == "" && $food_detail->CurrentAction == "") { ?>
<?php } ?>
<?php
$food_detail_list->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php if ($food_detail->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include_once "footer.php" ?>
<?php
$food_detail_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cfood_detail_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'food_detail';

	// Page object name
	var $PageObjName = 'food_detail_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $food_detail;
		if ($food_detail->UseTokenInUrl) $PageUrl .= "t=" . $food_detail->TableVar . "&"; // Add page token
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
		global $objForm, $food_detail;
		if ($food_detail->UseTokenInUrl) {
			if ($objForm)
				return ($food_detail->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($food_detail->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cfood_detail_list() {
		global $conn, $Language;

		// Language object
		if (!isset($Language)) $Language = new cLanguage();

		// Table object (food_detail)
		if (!isset($GLOBALS["food_detail"])) {
			$GLOBALS["food_detail"] = new cfood_detail();
			$GLOBALS["Table"] =& $GLOBALS["food_detail"];
		}

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->ExportPdfUrl = $this->PageUrl() . "export=pdf";
		$this->AddUrl = "food_detailadd.php";
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "food_detaildelete.php";
		$this->MultiUpdateUrl = "food_detailupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'food_detail', TRUE);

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
		global $food_detail;

		// Get grid add count
		$gridaddcnt = @$_GET[EW_TABLE_GRID_ADD_ROW_COUNT];
		if (is_numeric($gridaddcnt) && $gridaddcnt > 0)
			$food_detail->GridAddRowCount = $gridaddcnt;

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
		global $objForm, $Language, $gsFormError, $gsSearchError, $Security, $food_detail;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";
		if ($this->IsPageRequest()) { // Validate request

			// Handle reset command
			$this->ResetCmd();

			// Hide all options
			if ($food_detail->Export <> "" ||
				$food_detail->CurrentAction == "gridadd" ||
				$food_detail->CurrentAction == "gridedit") {
				$this->ListOptions->HideAllOptions();
				$this->ExportOptions->HideAllOptions();
			}

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$food_detail->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($food_detail->getRecordsPerPage() <> "") {
			$this->DisplayRecs = $food_detail->getRecordsPerPage(); // Restore from Session
		} else {
			$this->DisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Build search criteria
		ew_AddFilter($this->SearchWhere, $sSrchAdvanced);
		ew_AddFilter($this->SearchWhere, $sSrchBasic);

		// Call Recordset_Searching event
		$food_detail->Recordset_Searching($this->SearchWhere);

		// Save search criteria
		if ($this->SearchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$food_detail->setSearchWhere($this->SearchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->StartRec = 1; // Reset start record counter
				$food_detail->setStartRecordNumber($this->StartRec);
			}
		} else {
			$this->SearchWhere = $food_detail->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		ew_AddFilter($sFilter, $this->DbDetailFilter);
		ew_AddFilter($sFilter, $this->SearchWhere);

		// Set up filter in session
		$food_detail->setSessionWhere($sFilter);
		$food_detail->CurrentFilter = "";
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $food_detail;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $food_detail->user_name, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $food_detail->subfood_name, $Keyword);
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
		global $Security, $food_detail;
		$sSearchStr = "";
		$sSearchKeyword = $food_detail->BasicSearchKeyword;
		$sSearchType = $food_detail->BasicSearchType;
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
			$food_detail->setSessionBasicSearchKeyword($sSearchKeyword);
			$food_detail->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $food_detail;

		// Clear search WHERE clause
		$this->SearchWhere = "";
		$food_detail->setSearchWhere($this->SearchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $food_detail;
		$food_detail->setSessionBasicSearchKeyword("");
		$food_detail->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $food_detail;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$food_detail->BasicSearchKeyword = $food_detail->getSessionBasicSearchKeyword();
			$food_detail->BasicSearchType = $food_detail->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $food_detail;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$food_detail->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$food_detail->CurrentOrderType = @$_GET["ordertype"];
			$food_detail->UpdateSort($food_detail->user_name); // user_name
			$food_detail->UpdateSort($food_detail->subfood_name); // subfood_name
			$food_detail->UpdateSort($food_detail->no_of_persons); // no_of_persons
			$food_detail->UpdateSort($food_detail->price); // price
			$food_detail->UpdateSort($food_detail->date); // date
			$food_detail->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $food_detail;
		$sOrderBy = $food_detail->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($food_detail->SqlOrderBy() <> "") {
				$sOrderBy = $food_detail->SqlOrderBy();
				$food_detail->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $food_detail;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$food_detail->setSessionOrderBy($sOrderBy);
				$food_detail->user_name->setSort("");
				$food_detail->subfood_name->setSort("");
				$food_detail->no_of_persons->setSort("");
				$food_detail->price->setSort("");
				$food_detail->date->setSort("");
			}

			// Reset start position
			$this->StartRec = 1;
			$food_detail->setStartRecordNumber($this->StartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $Language, $food_detail;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $food_detail, $objForm;
		$this->ListOptions->LoadDefault();
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $food_detail;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $food_detail;
		if ($this->DisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->StartRec = $_GET[EW_TABLE_START_REC];
				$food_detail->setStartRecordNumber($this->StartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$PageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($PageNo)) {
					$this->StartRec = ($PageNo-1)*$this->DisplayRecs+1;
					if ($this->StartRec <= 0) {
						$this->StartRec = 1;
					} elseif ($this->StartRec >= intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1) {
						$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1;
					}
					$food_detail->setStartRecordNumber($this->StartRec);
				}
			}
		}
		$this->StartRec = $food_detail->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->StartRec) || $this->StartRec == "") { // Avoid invalid start record counter
			$this->StartRec = 1; // Reset start record counter
			$food_detail->setStartRecordNumber($this->StartRec);
		} elseif (intval($this->StartRec) > intval($this->TotalRecs)) { // Avoid starting record > total records
			$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to last page first record
			$food_detail->setStartRecordNumber($this->StartRec);
		} elseif (($this->StartRec-1) % $this->DisplayRecs <> 0) {
			$this->StartRec = intval(($this->StartRec-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to page boundary
			$food_detail->setStartRecordNumber($this->StartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $food_detail;
		$food_detail->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$food_detail->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $food_detail;

		// Call Recordset Selecting event
		$food_detail->Recordset_Selecting($food_detail->CurrentFilter);

		// Load List page SQL
		$sSql = $food_detail->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $rowcnt OFFSET $offset";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$food_detail->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $food_detail;
		$sFilter = $food_detail->KeyFilter();

		// Call Row Selecting event
		$food_detail->Row_Selecting($sFilter);

		// Load SQL based on filter
		$food_detail->CurrentFilter = $sFilter;
		$sSql = $food_detail->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$row = $rs->fields;
			$food_detail->Row_Selected($row);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $food_detail;
		if (!$rs || $rs->EOF) return;
		$food_detail->user_name->setDbValue($rs->fields('user_name'));
		$food_detail->subfood_name->setDbValue($rs->fields('subfood_name'));
		$food_detail->no_of_persons->setDbValue($rs->fields('no_of_persons'));
		$food_detail->price->setDbValue($rs->fields('price'));
		$food_detail->date->setDbValue($rs->fields('date'));
	}

	// Load old record
	function LoadOldRecord() {
		global $food_detail;

		// Load key values from Session
		$bValidKey = TRUE;

		// Load old recordset
		if ($bValidKey) {
			$food_detail->CurrentFilter = $food_detail->KeyFilter();
			$sSql = $food_detail->SQL();
			$this->OldRecordset = ew_LoadRecordset($sSql);
			$this->LoadRowValues($this->OldRecordset); // Load row values
		}
		return TRUE;
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $food_detail;

		// Initialize URLs
		$this->ViewUrl = $food_detail->ViewUrl();
		$this->EditUrl = $food_detail->EditUrl();
		$this->InlineEditUrl = $food_detail->InlineEditUrl();
		$this->CopyUrl = $food_detail->CopyUrl();
		$this->InlineCopyUrl = $food_detail->InlineCopyUrl();
		$this->DeleteUrl = $food_detail->DeleteUrl();

		// Call Row_Rendering event
		$food_detail->Row_Rendering();

		// Common render codes for all row types
		// user_name
		// subfood_name
		// no_of_persons
		// price
		// date

		if ($food_detail->RowType == EW_ROWTYPE_VIEW) { // View row

			// user_name
			$food_detail->user_name->ViewValue = $food_detail->user_name->CurrentValue;
			$food_detail->user_name->ViewCustomAttributes = "";

			// subfood_name
			$food_detail->subfood_name->ViewValue = $food_detail->subfood_name->CurrentValue;
			$food_detail->subfood_name->ViewCustomAttributes = "";

			// no_of_persons
			$food_detail->no_of_persons->ViewValue = $food_detail->no_of_persons->CurrentValue;
			$food_detail->no_of_persons->ViewCustomAttributes = "";

			// price
			$food_detail->price->ViewValue = $food_detail->price->CurrentValue;
			$food_detail->price->ViewCustomAttributes = "";

			// date
			$food_detail->date->ViewValue = $food_detail->date->CurrentValue;
			$food_detail->date->ViewValue = ew_FormatDateTime($food_detail->date->ViewValue, 5);
			$food_detail->date->ViewCustomAttributes = "";

			// user_name
			$food_detail->user_name->LinkCustomAttributes = "";
			$food_detail->user_name->HrefValue = "";
			$food_detail->user_name->TooltipValue = "";

			// subfood_name
			$food_detail->subfood_name->LinkCustomAttributes = "";
			$food_detail->subfood_name->HrefValue = "";
			$food_detail->subfood_name->TooltipValue = "";

			// no_of_persons
			$food_detail->no_of_persons->LinkCustomAttributes = "";
			$food_detail->no_of_persons->HrefValue = "";
			$food_detail->no_of_persons->TooltipValue = "";

			// price
			$food_detail->price->LinkCustomAttributes = "";
			$food_detail->price->HrefValue = "";
			$food_detail->price->TooltipValue = "";

			// date
			$food_detail->date->LinkCustomAttributes = "";
			$food_detail->date->HrefValue = "";
			$food_detail->date->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($food_detail->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$food_detail->Row_Rendered();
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
