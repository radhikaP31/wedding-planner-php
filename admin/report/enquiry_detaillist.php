<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg8.php" ?>
<?php include_once "ewmysql8.php" ?>
<?php include_once "phpfn8.php" ?>
<?php include_once "enquiry_detailinfo.php" ?>
<?php include_once "userfn8.php" ?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
$enquiry_detail_list = new cenquiry_detail_list();
$Page =& $enquiry_detail_list;

// Page init
$enquiry_detail_list->Page_Init();

// Page main
$enquiry_detail_list->Page_Main();
?>
<?php include_once "header.php" ?>
<?php if ($enquiry_detail->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var enquiry_detail_list = new ew_Page("enquiry_detail_list");

// page properties
enquiry_detail_list.PageID = "list"; // page ID
enquiry_detail_list.FormID = "fenquiry_detaillist"; // form ID
var EW_PAGE_ID = enquiry_detail_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
enquiry_detail_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
enquiry_detail_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
enquiry_detail_list.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
//-->

</script>
<?php } ?>
<?php if (($enquiry_detail->Export == "") || (EW_EXPORT_MASTER_RECORD && $enquiry_detail->Export == "print")) { ?>
<?php } ?>
<?php $enquiry_detail_list->ShowPageHeader(); ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$enquiry_detail_list->TotalRecs = $enquiry_detail->SelectRecordCount();
	} else {
		if ($enquiry_detail_list->Recordset = $enquiry_detail_list->LoadRecordset())
			$enquiry_detail_list->TotalRecs = $enquiry_detail_list->Recordset->RecordCount();
	}
	$enquiry_detail_list->StartRec = 1;
	if ($enquiry_detail_list->DisplayRecs <= 0 || ($enquiry_detail->Export <> "" && $enquiry_detail->ExportAll)) // Display all records
		$enquiry_detail_list->DisplayRecs = $enquiry_detail_list->TotalRecs;
	if (!($enquiry_detail->Export <> "" && $enquiry_detail->ExportAll))
		$enquiry_detail_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$enquiry_detail_list->Recordset = $enquiry_detail_list->LoadRecordset($enquiry_detail_list->StartRec-1, $enquiry_detail_list->DisplayRecs);
?>
<p class="phpmaker ewTitle" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeVIEW") ?><?php echo $enquiry_detail->TableCaption() ?>
&nbsp;&nbsp;<?php $enquiry_detail_list->ExportOptions->Render("body"); ?>
</p>
<?php if ($enquiry_detail->Export == "" && $enquiry_detail->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(enquiry_detail_list);" style="text-decoration: none;"><img id="enquiry_detail_list_SearchImage" src="phpimages/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="enquiry_detail_list_SearchPanel">
<form name="fenquiry_detaillistsrch" id="fenquiry_detaillistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="enquiry_detail">
<div class="ewBasicSearch">
<div id="xsr_1" class="ewCssTableRow">
	<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($enquiry_detail->getSessionBasicSearchKeyword()) ?>">
	<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
	<a href="<?php echo $enquiry_detail_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
</div>
<div id="xsr_2" class="ewCssTableRow">
	<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($enquiry_detail->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($enquiry_detail->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($enquiry_detail->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label>
</div>
</div>
</form>
</div>
<?php } ?>
<?php
$enquiry_detail_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fenquiry_detaillist" id="fenquiry_detaillist" class="ewForm" action="" method="post">
<input type="hidden" name="t" id="t" value="enquiry_detail">
<div id="gmp_enquiry_detail" class="ewGridMiddlePanel">
<?php if ($enquiry_detail_list->TotalRecs > 0) { ?>
<table cellspacing="0" data-rowhighlightclass="ewTableHighlightRow" data-rowselectclass="ewTableSelectRow" data-roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $enquiry_detail->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$enquiry_detail_list->RenderListOptions();

// Render list options (header, left)
$enquiry_detail_list->ListOptions->Render("header", "left");
?>
<?php if ($enquiry_detail->name->Visible) { // name ?>
	<?php if ($enquiry_detail->SortUrl($enquiry_detail->name) == "") { ?>
		<td><?php echo $enquiry_detail->name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $enquiry_detail->SortUrl($enquiry_detail->name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $enquiry_detail->name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($enquiry_detail->name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($enquiry_detail->name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($enquiry_detail->email_id->Visible) { // email_id ?>
	<?php if ($enquiry_detail->SortUrl($enquiry_detail->email_id) == "") { ?>
		<td><?php echo $enquiry_detail->email_id->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $enquiry_detail->SortUrl($enquiry_detail->email_id) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $enquiry_detail->email_id->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($enquiry_detail->email_id->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($enquiry_detail->email_id->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($enquiry_detail->phone_no->Visible) { // phone_no ?>
	<?php if ($enquiry_detail->SortUrl($enquiry_detail->phone_no) == "") { ?>
		<td><?php echo $enquiry_detail->phone_no->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $enquiry_detail->SortUrl($enquiry_detail->phone_no) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $enquiry_detail->phone_no->FldCaption() ?></td><td style="width: 10px;"><?php if ($enquiry_detail->phone_no->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($enquiry_detail->phone_no->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$enquiry_detail_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($enquiry_detail->ExportAll && $enquiry_detail->Export <> "") {
	$enquiry_detail_list->StopRec = $enquiry_detail_list->TotalRecs;
} else {

	// Set the last record to display
	if ($enquiry_detail_list->TotalRecs > $enquiry_detail_list->StartRec + $enquiry_detail_list->DisplayRecs - 1)
		$enquiry_detail_list->StopRec = $enquiry_detail_list->StartRec + $enquiry_detail_list->DisplayRecs - 1;
	else
		$enquiry_detail_list->StopRec = $enquiry_detail_list->TotalRecs;
}
$enquiry_detail_list->RecCnt = $enquiry_detail_list->StartRec - 1;
if ($enquiry_detail_list->Recordset && !$enquiry_detail_list->Recordset->EOF) {
	$enquiry_detail_list->Recordset->MoveFirst();
	if (!$bSelectLimit && $enquiry_detail_list->StartRec > 1)
		$enquiry_detail_list->Recordset->Move($enquiry_detail_list->StartRec - 1);
} elseif (!$enquiry_detail->AllowAddDeleteRow && $enquiry_detail_list->StopRec == 0) {
	$enquiry_detail_list->StopRec = $enquiry_detail->GridAddRowCount;
}

// Initialize aggregate
$enquiry_detail->RowType = EW_ROWTYPE_AGGREGATEINIT;
$enquiry_detail->ResetAttrs();
$enquiry_detail_list->RenderRow();
$enquiry_detail_list->RowCnt = 0;
while ($enquiry_detail_list->RecCnt < $enquiry_detail_list->StopRec) {
	$enquiry_detail_list->RecCnt++;
	if (intval($enquiry_detail_list->RecCnt) >= intval($enquiry_detail_list->StartRec)) {
		$enquiry_detail_list->RowCnt++;

		// Set up key count
		$enquiry_detail_list->KeyCount = $enquiry_detail_list->RowIndex;

		// Init row class and style
		$enquiry_detail->ResetAttrs();
		$enquiry_detail->CssClass = "";
		$enquiry_detail->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
		if (!empty($enquiry_detail_list->RowIndex))
			$enquiry_detail->RowAttrs = array_merge($enquiry_detail->RowAttrs, array('data-rowindex'=>$enquiry_detail_list->RowIndex, 'id'=>'r' . $enquiry_detail_list->RowIndex . '_enquiry_detail'));
		if ($enquiry_detail->CurrentAction == "gridadd") {
			$enquiry_detail_list->LoadDefaultValues(); // Load default values
		} else {
			$enquiry_detail_list->LoadRowValues($enquiry_detail_list->Recordset); // Load row values
		}
		$enquiry_detail->RowType = EW_ROWTYPE_VIEW; // Render view

		// Render row
		$enquiry_detail_list->RenderRow();

		// Render list options
		$enquiry_detail_list->RenderListOptions();
?>
	<tr<?php echo $enquiry_detail->RowAttributes() ?>>
<?php

// Render list options (body, left)
$enquiry_detail_list->ListOptions->Render("body", "left");
?>
	<?php if ($enquiry_detail->name->Visible) { // name ?>
		<td<?php echo $enquiry_detail->name->CellAttributes() ?>>
<div<?php echo $enquiry_detail->name->ViewAttributes() ?>><?php echo $enquiry_detail->name->ListViewValue() ?></div>
<a name="<?php echo $enquiry_detail_list->PageObjName . "_row_" . $enquiry_detail_list->RowCnt ?>" id="<?php echo $enquiry_detail_list->PageObjName . "_row_" . $enquiry_detail_list->RowCnt ?>"></a></td>
	<?php } ?>
	<?php if ($enquiry_detail->email_id->Visible) { // email_id ?>
		<td<?php echo $enquiry_detail->email_id->CellAttributes() ?>>
<div<?php echo $enquiry_detail->email_id->ViewAttributes() ?>><?php echo $enquiry_detail->email_id->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($enquiry_detail->phone_no->Visible) { // phone_no ?>
		<td<?php echo $enquiry_detail->phone_no->CellAttributes() ?>>
<div<?php echo $enquiry_detail->phone_no->ViewAttributes() ?>><?php echo $enquiry_detail->phone_no->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$enquiry_detail_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($enquiry_detail->CurrentAction <> "gridadd")
		$enquiry_detail_list->Recordset->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($enquiry_detail_list->Recordset)
	$enquiry_detail_list->Recordset->Close();
?>
<?php if ($enquiry_detail->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($enquiry_detail->CurrentAction <> "gridadd" && $enquiry_detail->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($enquiry_detail_list->Pager)) $enquiry_detail_list->Pager = new cPrevNextPager($enquiry_detail_list->StartRec, $enquiry_detail_list->DisplayRecs, $enquiry_detail_list->TotalRecs) ?>
<?php if ($enquiry_detail_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($enquiry_detail_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $enquiry_detail_list->PageUrl() ?>start=<?php echo $enquiry_detail_list->Pager->FirstButton->Start ?>"><img src="phpimages/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phpimages/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($enquiry_detail_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $enquiry_detail_list->PageUrl() ?>start=<?php echo $enquiry_detail_list->Pager->PrevButton->Start ?>"><img src="phpimages/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phpimages/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $enquiry_detail_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($enquiry_detail_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $enquiry_detail_list->PageUrl() ?>start=<?php echo $enquiry_detail_list->Pager->NextButton->Start ?>"><img src="phpimages/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phpimages/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($enquiry_detail_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $enquiry_detail_list->PageUrl() ?>start=<?php echo $enquiry_detail_list->Pager->LastButton->Start ?>"><img src="phpimages/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phpimages/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $enquiry_detail_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $enquiry_detail_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $enquiry_detail_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $enquiry_detail_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($enquiry_detail_list->SearchWhere == "0=101") { ?>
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
<?php if ($enquiry_detail->Export == "" && $enquiry_detail->CurrentAction == "") { ?>
<?php } ?>
<?php
$enquiry_detail_list->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php if ($enquiry_detail->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include_once "footer.php" ?>
<?php
$enquiry_detail_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cenquiry_detail_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'enquiry_detail';

	// Page object name
	var $PageObjName = 'enquiry_detail_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $enquiry_detail;
		if ($enquiry_detail->UseTokenInUrl) $PageUrl .= "t=" . $enquiry_detail->TableVar . "&"; // Add page token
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
		global $objForm, $enquiry_detail;
		if ($enquiry_detail->UseTokenInUrl) {
			if ($objForm)
				return ($enquiry_detail->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($enquiry_detail->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cenquiry_detail_list() {
		global $conn, $Language;

		// Language object
		if (!isset($Language)) $Language = new cLanguage();

		// Table object (enquiry_detail)
		if (!isset($GLOBALS["enquiry_detail"])) {
			$GLOBALS["enquiry_detail"] = new cenquiry_detail();
			$GLOBALS["Table"] =& $GLOBALS["enquiry_detail"];
		}

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->ExportPdfUrl = $this->PageUrl() . "export=pdf";
		$this->AddUrl = "enquiry_detailadd.php";
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "enquiry_detaildelete.php";
		$this->MultiUpdateUrl = "enquiry_detailupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'enquiry_detail', TRUE);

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
		global $enquiry_detail;

		// Get grid add count
		$gridaddcnt = @$_GET[EW_TABLE_GRID_ADD_ROW_COUNT];
		if (is_numeric($gridaddcnt) && $gridaddcnt > 0)
			$enquiry_detail->GridAddRowCount = $gridaddcnt;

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
		global $objForm, $Language, $gsFormError, $gsSearchError, $Security, $enquiry_detail;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";
		if ($this->IsPageRequest()) { // Validate request

			// Handle reset command
			$this->ResetCmd();

			// Hide all options
			if ($enquiry_detail->Export <> "" ||
				$enquiry_detail->CurrentAction == "gridadd" ||
				$enquiry_detail->CurrentAction == "gridedit") {
				$this->ListOptions->HideAllOptions();
				$this->ExportOptions->HideAllOptions();
			}

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$enquiry_detail->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($enquiry_detail->getRecordsPerPage() <> "") {
			$this->DisplayRecs = $enquiry_detail->getRecordsPerPage(); // Restore from Session
		} else {
			$this->DisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Build search criteria
		ew_AddFilter($this->SearchWhere, $sSrchAdvanced);
		ew_AddFilter($this->SearchWhere, $sSrchBasic);

		// Call Recordset_Searching event
		$enquiry_detail->Recordset_Searching($this->SearchWhere);

		// Save search criteria
		if ($this->SearchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$enquiry_detail->setSearchWhere($this->SearchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->StartRec = 1; // Reset start record counter
				$enquiry_detail->setStartRecordNumber($this->StartRec);
			}
		} else {
			$this->SearchWhere = $enquiry_detail->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		ew_AddFilter($sFilter, $this->DbDetailFilter);
		ew_AddFilter($sFilter, $this->SearchWhere);

		// Set up filter in session
		$enquiry_detail->setSessionWhere($sFilter);
		$enquiry_detail->CurrentFilter = "";
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $enquiry_detail;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $enquiry_detail->name, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $enquiry_detail->email_id, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $enquiry_detail->enquiry, $Keyword);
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
		global $Security, $enquiry_detail;
		$sSearchStr = "";
		$sSearchKeyword = $enquiry_detail->BasicSearchKeyword;
		$sSearchType = $enquiry_detail->BasicSearchType;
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
			$enquiry_detail->setSessionBasicSearchKeyword($sSearchKeyword);
			$enquiry_detail->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $enquiry_detail;

		// Clear search WHERE clause
		$this->SearchWhere = "";
		$enquiry_detail->setSearchWhere($this->SearchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $enquiry_detail;
		$enquiry_detail->setSessionBasicSearchKeyword("");
		$enquiry_detail->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $enquiry_detail;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$enquiry_detail->BasicSearchKeyword = $enquiry_detail->getSessionBasicSearchKeyword();
			$enquiry_detail->BasicSearchType = $enquiry_detail->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $enquiry_detail;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$enquiry_detail->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$enquiry_detail->CurrentOrderType = @$_GET["ordertype"];
			$enquiry_detail->UpdateSort($enquiry_detail->name); // name
			$enquiry_detail->UpdateSort($enquiry_detail->email_id); // email_id
			$enquiry_detail->UpdateSort($enquiry_detail->phone_no); // phone_no
			$enquiry_detail->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $enquiry_detail;
		$sOrderBy = $enquiry_detail->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($enquiry_detail->SqlOrderBy() <> "") {
				$sOrderBy = $enquiry_detail->SqlOrderBy();
				$enquiry_detail->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $enquiry_detail;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$enquiry_detail->setSessionOrderBy($sOrderBy);
				$enquiry_detail->name->setSort("");
				$enquiry_detail->email_id->setSort("");
				$enquiry_detail->phone_no->setSort("");
			}

			// Reset start position
			$this->StartRec = 1;
			$enquiry_detail->setStartRecordNumber($this->StartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $Language, $enquiry_detail;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $enquiry_detail, $objForm;
		$this->ListOptions->LoadDefault();
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $enquiry_detail;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $enquiry_detail;
		if ($this->DisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->StartRec = $_GET[EW_TABLE_START_REC];
				$enquiry_detail->setStartRecordNumber($this->StartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$PageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($PageNo)) {
					$this->StartRec = ($PageNo-1)*$this->DisplayRecs+1;
					if ($this->StartRec <= 0) {
						$this->StartRec = 1;
					} elseif ($this->StartRec >= intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1) {
						$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1;
					}
					$enquiry_detail->setStartRecordNumber($this->StartRec);
				}
			}
		}
		$this->StartRec = $enquiry_detail->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->StartRec) || $this->StartRec == "") { // Avoid invalid start record counter
			$this->StartRec = 1; // Reset start record counter
			$enquiry_detail->setStartRecordNumber($this->StartRec);
		} elseif (intval($this->StartRec) > intval($this->TotalRecs)) { // Avoid starting record > total records
			$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to last page first record
			$enquiry_detail->setStartRecordNumber($this->StartRec);
		} elseif (($this->StartRec-1) % $this->DisplayRecs <> 0) {
			$this->StartRec = intval(($this->StartRec-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to page boundary
			$enquiry_detail->setStartRecordNumber($this->StartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $enquiry_detail;
		$enquiry_detail->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$enquiry_detail->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $enquiry_detail;

		// Call Recordset Selecting event
		$enquiry_detail->Recordset_Selecting($enquiry_detail->CurrentFilter);

		// Load List page SQL
		$sSql = $enquiry_detail->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $rowcnt OFFSET $offset";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$enquiry_detail->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $enquiry_detail;
		$sFilter = $enquiry_detail->KeyFilter();

		// Call Row Selecting event
		$enquiry_detail->Row_Selecting($sFilter);

		// Load SQL based on filter
		$enquiry_detail->CurrentFilter = $sFilter;
		$sSql = $enquiry_detail->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$row = $rs->fields;
			$enquiry_detail->Row_Selected($row);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $enquiry_detail;
		if (!$rs || $rs->EOF) return;
		$enquiry_detail->name->setDbValue($rs->fields('name'));
		$enquiry_detail->email_id->setDbValue($rs->fields('email_id'));
		$enquiry_detail->phone_no->setDbValue($rs->fields('phone_no'));
		$enquiry_detail->enquiry->setDbValue($rs->fields('enquiry'));
	}

	// Load old record
	function LoadOldRecord() {
		global $enquiry_detail;

		// Load key values from Session
		$bValidKey = TRUE;

		// Load old recordset
		if ($bValidKey) {
			$enquiry_detail->CurrentFilter = $enquiry_detail->KeyFilter();
			$sSql = $enquiry_detail->SQL();
			$this->OldRecordset = ew_LoadRecordset($sSql);
			$this->LoadRowValues($this->OldRecordset); // Load row values
		}
		return TRUE;
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $enquiry_detail;

		// Initialize URLs
		$this->ViewUrl = $enquiry_detail->ViewUrl();
		$this->EditUrl = $enquiry_detail->EditUrl();
		$this->InlineEditUrl = $enquiry_detail->InlineEditUrl();
		$this->CopyUrl = $enquiry_detail->CopyUrl();
		$this->InlineCopyUrl = $enquiry_detail->InlineCopyUrl();
		$this->DeleteUrl = $enquiry_detail->DeleteUrl();

		// Call Row_Rendering event
		$enquiry_detail->Row_Rendering();

		// Common render codes for all row types
		// name
		// email_id
		// phone_no
		// enquiry

		if ($enquiry_detail->RowType == EW_ROWTYPE_VIEW) { // View row

			// name
			$enquiry_detail->name->ViewValue = $enquiry_detail->name->CurrentValue;
			$enquiry_detail->name->ViewCustomAttributes = "";

			// email_id
			$enquiry_detail->email_id->ViewValue = $enquiry_detail->email_id->CurrentValue;
			$enquiry_detail->email_id->ViewCustomAttributes = "";

			// phone_no
			$enquiry_detail->phone_no->ViewValue = $enquiry_detail->phone_no->CurrentValue;
			$enquiry_detail->phone_no->ViewCustomAttributes = "";

			// name
			$enquiry_detail->name->LinkCustomAttributes = "";
			$enquiry_detail->name->HrefValue = "";
			$enquiry_detail->name->TooltipValue = "";

			// email_id
			$enquiry_detail->email_id->LinkCustomAttributes = "";
			$enquiry_detail->email_id->HrefValue = "";
			$enquiry_detail->email_id->TooltipValue = "";

			// phone_no
			$enquiry_detail->phone_no->LinkCustomAttributes = "";
			$enquiry_detail->phone_no->HrefValue = "";
			$enquiry_detail->phone_no->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($enquiry_detail->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$enquiry_detail->Row_Rendered();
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
