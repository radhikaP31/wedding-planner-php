<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include_once "ewcfg8.php" ?>
<?php include_once "ewmysql8.php" ?>
<?php include_once "phpfn8.php" ?>
<?php include_once "enquiry_detailsinfo.php" ?>
<?php include_once "userfn8.php" ?>
<?php ew_Header(FALSE) ?>
<?php

// Create page object
$enquiry_details_list = new cenquiry_details_list();
$Page =& $enquiry_details_list;

// Page init
$enquiry_details_list->Page_Init();

// Page main
$enquiry_details_list->Page_Main();
?>
<?php include_once "header.php" ?>
<?php if ($enquiry_details->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var enquiry_details_list = new ew_Page("enquiry_details_list");

// page properties
enquiry_details_list.PageID = "list"; // page ID
enquiry_details_list.FormID = "fenquiry_detailslist"; // form ID
var EW_PAGE_ID = enquiry_details_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
enquiry_details_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
enquiry_details_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
enquiry_details_list.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
//-->

</script>
<?php } ?>
<?php if (($enquiry_details->Export == "") || (EW_EXPORT_MASTER_RECORD && $enquiry_details->Export == "print")) { ?>
<?php } ?>
<?php $enquiry_details_list->ShowPageHeader(); ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$enquiry_details_list->TotalRecs = $enquiry_details->SelectRecordCount();
	} else {
		if ($enquiry_details_list->Recordset = $enquiry_details_list->LoadRecordset())
			$enquiry_details_list->TotalRecs = $enquiry_details_list->Recordset->RecordCount();
	}
	$enquiry_details_list->StartRec = 1;
	if ($enquiry_details_list->DisplayRecs <= 0 || ($enquiry_details->Export <> "" && $enquiry_details->ExportAll)) // Display all records
		$enquiry_details_list->DisplayRecs = $enquiry_details_list->TotalRecs;
	if (!($enquiry_details->Export <> "" && $enquiry_details->ExportAll))
		$enquiry_details_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$enquiry_details_list->Recordset = $enquiry_details_list->LoadRecordset($enquiry_details_list->StartRec-1, $enquiry_details_list->DisplayRecs);
?>
<p class="phpmaker ewTitle" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeVIEW") ?><?php echo $enquiry_details->TableCaption() ?>
&nbsp;&nbsp;<?php $enquiry_details_list->ExportOptions->Render("body"); ?>
</p>
<?php if ($enquiry_details->Export == "" && $enquiry_details->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(enquiry_details_list);" style="text-decoration: none;"><img id="enquiry_details_list_SearchImage" src="phpimages/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="enquiry_details_list_SearchPanel">
<form name="fenquiry_detailslistsrch" id="fenquiry_detailslistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="enquiry_details">
<div class="ewBasicSearch">
<div id="xsr_1" class="ewCssTableRow">
	<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($enquiry_details->getSessionBasicSearchKeyword()) ?>">
	<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
	<a href="<?php echo $enquiry_details_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
</div>
<div id="xsr_2" class="ewCssTableRow">
	<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($enquiry_details->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($enquiry_details->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($enquiry_details->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label>
</div>
</div>
</form>
</div>
<?php } ?>
<?php
$enquiry_details_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fenquiry_detailslist" id="fenquiry_detailslist" class="ewForm" action="" method="post">
<input type="hidden" name="t" id="t" value="enquiry_details">
<div id="gmp_enquiry_details" class="ewGridMiddlePanel">
<?php if ($enquiry_details_list->TotalRecs > 0) { ?>
<table cellspacing="0" data-rowhighlightclass="ewTableHighlightRow" data-rowselectclass="ewTableSelectRow" data-roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $enquiry_details->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$enquiry_details_list->RenderListOptions();

// Render list options (header, left)
$enquiry_details_list->ListOptions->Render("header", "left");
?>
<?php if ($enquiry_details->name->Visible) { // name ?>
	<?php if ($enquiry_details->SortUrl($enquiry_details->name) == "") { ?>
		<td><?php echo $enquiry_details->name->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $enquiry_details->SortUrl($enquiry_details->name) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $enquiry_details->name->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($enquiry_details->name->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($enquiry_details->name->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($enquiry_details->email_id->Visible) { // email_id ?>
	<?php if ($enquiry_details->SortUrl($enquiry_details->email_id) == "") { ?>
		<td><?php echo $enquiry_details->email_id->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $enquiry_details->SortUrl($enquiry_details->email_id) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $enquiry_details->email_id->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($enquiry_details->email_id->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($enquiry_details->email_id->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($enquiry_details->phone_no->Visible) { // phone_no ?>
	<?php if ($enquiry_details->SortUrl($enquiry_details->phone_no) == "") { ?>
		<td><?php echo $enquiry_details->phone_no->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $enquiry_details->SortUrl($enquiry_details->phone_no) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $enquiry_details->phone_no->FldCaption() ?></td><td style="width: 10px;"><?php if ($enquiry_details->phone_no->getSort() == "ASC") { ?><img src="phpimages/sortup.gif" width="10" height="9" border="0"><?php } elseif ($enquiry_details->phone_no->getSort() == "DESC") { ?><img src="phpimages/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$enquiry_details_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($enquiry_details->ExportAll && $enquiry_details->Export <> "") {
	$enquiry_details_list->StopRec = $enquiry_details_list->TotalRecs;
} else {

	// Set the last record to display
	if ($enquiry_details_list->TotalRecs > $enquiry_details_list->StartRec + $enquiry_details_list->DisplayRecs - 1)
		$enquiry_details_list->StopRec = $enquiry_details_list->StartRec + $enquiry_details_list->DisplayRecs - 1;
	else
		$enquiry_details_list->StopRec = $enquiry_details_list->TotalRecs;
}
$enquiry_details_list->RecCnt = $enquiry_details_list->StartRec - 1;
if ($enquiry_details_list->Recordset && !$enquiry_details_list->Recordset->EOF) {
	$enquiry_details_list->Recordset->MoveFirst();
	if (!$bSelectLimit && $enquiry_details_list->StartRec > 1)
		$enquiry_details_list->Recordset->Move($enquiry_details_list->StartRec - 1);
} elseif (!$enquiry_details->AllowAddDeleteRow && $enquiry_details_list->StopRec == 0) {
	$enquiry_details_list->StopRec = $enquiry_details->GridAddRowCount;
}

// Initialize aggregate
$enquiry_details->RowType = EW_ROWTYPE_AGGREGATEINIT;
$enquiry_details->ResetAttrs();
$enquiry_details_list->RenderRow();
$enquiry_details_list->RowCnt = 0;
while ($enquiry_details_list->RecCnt < $enquiry_details_list->StopRec) {
	$enquiry_details_list->RecCnt++;
	if (intval($enquiry_details_list->RecCnt) >= intval($enquiry_details_list->StartRec)) {
		$enquiry_details_list->RowCnt++;

		// Set up key count
		$enquiry_details_list->KeyCount = $enquiry_details_list->RowIndex;

		// Init row class and style
		$enquiry_details->ResetAttrs();
		$enquiry_details->CssClass = "";
		$enquiry_details->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
		if (!empty($enquiry_details_list->RowIndex))
			$enquiry_details->RowAttrs = array_merge($enquiry_details->RowAttrs, array('data-rowindex'=>$enquiry_details_list->RowIndex, 'id'=>'r' . $enquiry_details_list->RowIndex . '_enquiry_details'));
		if ($enquiry_details->CurrentAction == "gridadd") {
			$enquiry_details_list->LoadDefaultValues(); // Load default values
		} else {
			$enquiry_details_list->LoadRowValues($enquiry_details_list->Recordset); // Load row values
		}
		$enquiry_details->RowType = EW_ROWTYPE_VIEW; // Render view

		// Render row
		$enquiry_details_list->RenderRow();

		// Render list options
		$enquiry_details_list->RenderListOptions();
?>
	<tr<?php echo $enquiry_details->RowAttributes() ?>>
<?php

// Render list options (body, left)
$enquiry_details_list->ListOptions->Render("body", "left");
?>
	<?php if ($enquiry_details->name->Visible) { // name ?>
		<td<?php echo $enquiry_details->name->CellAttributes() ?>>
<div<?php echo $enquiry_details->name->ViewAttributes() ?>><?php echo $enquiry_details->name->ListViewValue() ?></div>
<a name="<?php echo $enquiry_details_list->PageObjName . "_row_" . $enquiry_details_list->RowCnt ?>" id="<?php echo $enquiry_details_list->PageObjName . "_row_" . $enquiry_details_list->RowCnt ?>"></a></td>
	<?php } ?>
	<?php if ($enquiry_details->email_id->Visible) { // email_id ?>
		<td<?php echo $enquiry_details->email_id->CellAttributes() ?>>
<div<?php echo $enquiry_details->email_id->ViewAttributes() ?>><?php echo $enquiry_details->email_id->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($enquiry_details->phone_no->Visible) { // phone_no ?>
		<td<?php echo $enquiry_details->phone_no->CellAttributes() ?>>
<div<?php echo $enquiry_details->phone_no->ViewAttributes() ?>><?php echo $enquiry_details->phone_no->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$enquiry_details_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($enquiry_details->CurrentAction <> "gridadd")
		$enquiry_details_list->Recordset->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($enquiry_details_list->Recordset)
	$enquiry_details_list->Recordset->Close();
?>
<?php if ($enquiry_details->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($enquiry_details->CurrentAction <> "gridadd" && $enquiry_details->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($enquiry_details_list->Pager)) $enquiry_details_list->Pager = new cPrevNextPager($enquiry_details_list->StartRec, $enquiry_details_list->DisplayRecs, $enquiry_details_list->TotalRecs) ?>
<?php if ($enquiry_details_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($enquiry_details_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $enquiry_details_list->PageUrl() ?>start=<?php echo $enquiry_details_list->Pager->FirstButton->Start ?>"><img src="phpimages/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phpimages/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($enquiry_details_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $enquiry_details_list->PageUrl() ?>start=<?php echo $enquiry_details_list->Pager->PrevButton->Start ?>"><img src="phpimages/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="phpimages/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $enquiry_details_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($enquiry_details_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $enquiry_details_list->PageUrl() ?>start=<?php echo $enquiry_details_list->Pager->NextButton->Start ?>"><img src="phpimages/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phpimages/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($enquiry_details_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $enquiry_details_list->PageUrl() ?>start=<?php echo $enquiry_details_list->Pager->LastButton->Start ?>"><img src="phpimages/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="phpimages/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $enquiry_details_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $enquiry_details_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $enquiry_details_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $enquiry_details_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($enquiry_details_list->SearchWhere == "0=101") { ?>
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
<?php if ($enquiry_details->Export == "" && $enquiry_details->CurrentAction == "") { ?>
<?php } ?>
<?php
$enquiry_details_list->ShowPageFooter();
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
?>
<?php if ($enquiry_details->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include_once "footer.php" ?>
<?php
$enquiry_details_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cenquiry_details_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'enquiry_details';

	// Page object name
	var $PageObjName = 'enquiry_details_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $enquiry_details;
		if ($enquiry_details->UseTokenInUrl) $PageUrl .= "t=" . $enquiry_details->TableVar . "&"; // Add page token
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
		global $objForm, $enquiry_details;
		if ($enquiry_details->UseTokenInUrl) {
			if ($objForm)
				return ($enquiry_details->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($enquiry_details->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cenquiry_details_list() {
		global $conn, $Language;

		// Language object
		if (!isset($Language)) $Language = new cLanguage();

		// Table object (enquiry_details)
		if (!isset($GLOBALS["enquiry_details"])) {
			$GLOBALS["enquiry_details"] = new cenquiry_details();
			$GLOBALS["Table"] =& $GLOBALS["enquiry_details"];
		}

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->ExportPdfUrl = $this->PageUrl() . "export=pdf";
		$this->AddUrl = "enquiry_detailsadd.php";
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "enquiry_detailsdelete.php";
		$this->MultiUpdateUrl = "enquiry_detailsupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'enquiry_details', TRUE);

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
		global $enquiry_details;

		// Get grid add count
		$gridaddcnt = @$_GET[EW_TABLE_GRID_ADD_ROW_COUNT];
		if (is_numeric($gridaddcnt) && $gridaddcnt > 0)
			$enquiry_details->GridAddRowCount = $gridaddcnt;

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
		global $objForm, $Language, $gsFormError, $gsSearchError, $Security, $enquiry_details;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";
		if ($this->IsPageRequest()) { // Validate request

			// Handle reset command
			$this->ResetCmd();

			// Hide all options
			if ($enquiry_details->Export <> "" ||
				$enquiry_details->CurrentAction == "gridadd" ||
				$enquiry_details->CurrentAction == "gridedit") {
				$this->ListOptions->HideAllOptions();
				$this->ExportOptions->HideAllOptions();
			}

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$enquiry_details->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($enquiry_details->getRecordsPerPage() <> "") {
			$this->DisplayRecs = $enquiry_details->getRecordsPerPage(); // Restore from Session
		} else {
			$this->DisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Build search criteria
		ew_AddFilter($this->SearchWhere, $sSrchAdvanced);
		ew_AddFilter($this->SearchWhere, $sSrchBasic);

		// Call Recordset_Searching event
		$enquiry_details->Recordset_Searching($this->SearchWhere);

		// Save search criteria
		if ($this->SearchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$enquiry_details->setSearchWhere($this->SearchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->StartRec = 1; // Reset start record counter
				$enquiry_details->setStartRecordNumber($this->StartRec);
			}
		} else {
			$this->SearchWhere = $enquiry_details->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		ew_AddFilter($sFilter, $this->DbDetailFilter);
		ew_AddFilter($sFilter, $this->SearchWhere);

		// Set up filter in session
		$enquiry_details->setSessionWhere($sFilter);
		$enquiry_details->CurrentFilter = "";
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $enquiry_details;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $enquiry_details->name, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $enquiry_details->email_id, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $enquiry_details->enquiry, $Keyword);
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
		global $Security, $enquiry_details;
		$sSearchStr = "";
		$sSearchKeyword = $enquiry_details->BasicSearchKeyword;
		$sSearchType = $enquiry_details->BasicSearchType;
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
			$enquiry_details->setSessionBasicSearchKeyword($sSearchKeyword);
			$enquiry_details->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $enquiry_details;

		// Clear search WHERE clause
		$this->SearchWhere = "";
		$enquiry_details->setSearchWhere($this->SearchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $enquiry_details;
		$enquiry_details->setSessionBasicSearchKeyword("");
		$enquiry_details->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $enquiry_details;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$enquiry_details->BasicSearchKeyword = $enquiry_details->getSessionBasicSearchKeyword();
			$enquiry_details->BasicSearchType = $enquiry_details->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $enquiry_details;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$enquiry_details->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$enquiry_details->CurrentOrderType = @$_GET["ordertype"];
			$enquiry_details->UpdateSort($enquiry_details->name); // name
			$enquiry_details->UpdateSort($enquiry_details->email_id); // email_id
			$enquiry_details->UpdateSort($enquiry_details->phone_no); // phone_no
			$enquiry_details->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $enquiry_details;
		$sOrderBy = $enquiry_details->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($enquiry_details->SqlOrderBy() <> "") {
				$sOrderBy = $enquiry_details->SqlOrderBy();
				$enquiry_details->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $enquiry_details;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$enquiry_details->setSessionOrderBy($sOrderBy);
				$enquiry_details->name->setSort("");
				$enquiry_details->email_id->setSort("");
				$enquiry_details->phone_no->setSort("");
			}

			// Reset start position
			$this->StartRec = 1;
			$enquiry_details->setStartRecordNumber($this->StartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $Language, $enquiry_details;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $enquiry_details, $objForm;
		$this->ListOptions->LoadDefault();
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $enquiry_details;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $enquiry_details;
		if ($this->DisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->StartRec = $_GET[EW_TABLE_START_REC];
				$enquiry_details->setStartRecordNumber($this->StartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$PageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($PageNo)) {
					$this->StartRec = ($PageNo-1)*$this->DisplayRecs+1;
					if ($this->StartRec <= 0) {
						$this->StartRec = 1;
					} elseif ($this->StartRec >= intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1) {
						$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1;
					}
					$enquiry_details->setStartRecordNumber($this->StartRec);
				}
			}
		}
		$this->StartRec = $enquiry_details->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->StartRec) || $this->StartRec == "") { // Avoid invalid start record counter
			$this->StartRec = 1; // Reset start record counter
			$enquiry_details->setStartRecordNumber($this->StartRec);
		} elseif (intval($this->StartRec) > intval($this->TotalRecs)) { // Avoid starting record > total records
			$this->StartRec = intval(($this->TotalRecs-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to last page first record
			$enquiry_details->setStartRecordNumber($this->StartRec);
		} elseif (($this->StartRec-1) % $this->DisplayRecs <> 0) {
			$this->StartRec = intval(($this->StartRec-1)/$this->DisplayRecs)*$this->DisplayRecs+1; // Point to page boundary
			$enquiry_details->setStartRecordNumber($this->StartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $enquiry_details;
		$enquiry_details->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$enquiry_details->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $enquiry_details;

		// Call Recordset Selecting event
		$enquiry_details->Recordset_Selecting($enquiry_details->CurrentFilter);

		// Load List page SQL
		$sSql = $enquiry_details->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $rowcnt OFFSET $offset";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$enquiry_details->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $enquiry_details;
		$sFilter = $enquiry_details->KeyFilter();

		// Call Row Selecting event
		$enquiry_details->Row_Selecting($sFilter);

		// Load SQL based on filter
		$enquiry_details->CurrentFilter = $sFilter;
		$sSql = $enquiry_details->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$row = $rs->fields;
			$enquiry_details->Row_Selected($row);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $enquiry_details;
		if (!$rs || $rs->EOF) return;
		$enquiry_details->name->setDbValue($rs->fields('name'));
		$enquiry_details->email_id->setDbValue($rs->fields('email_id'));
		$enquiry_details->phone_no->setDbValue($rs->fields('phone_no'));
		$enquiry_details->enquiry->setDbValue($rs->fields('enquiry'));
	}

	// Load old record
	function LoadOldRecord() {
		global $enquiry_details;

		// Load key values from Session
		$bValidKey = TRUE;

		// Load old recordset
		if ($bValidKey) {
			$enquiry_details->CurrentFilter = $enquiry_details->KeyFilter();
			$sSql = $enquiry_details->SQL();
			$this->OldRecordset = ew_LoadRecordset($sSql);
			$this->LoadRowValues($this->OldRecordset); // Load row values
		}
		return TRUE;
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $enquiry_details;

		// Initialize URLs
		$this->ViewUrl = $enquiry_details->ViewUrl();
		$this->EditUrl = $enquiry_details->EditUrl();
		$this->InlineEditUrl = $enquiry_details->InlineEditUrl();
		$this->CopyUrl = $enquiry_details->CopyUrl();
		$this->InlineCopyUrl = $enquiry_details->InlineCopyUrl();
		$this->DeleteUrl = $enquiry_details->DeleteUrl();

		// Call Row_Rendering event
		$enquiry_details->Row_Rendering();

		// Common render codes for all row types
		// name
		// email_id
		// phone_no
		// enquiry

		if ($enquiry_details->RowType == EW_ROWTYPE_VIEW) { // View row

			// name
			$enquiry_details->name->ViewValue = $enquiry_details->name->CurrentValue;
			$enquiry_details->name->ViewCustomAttributes = "";

			// email_id
			$enquiry_details->email_id->ViewValue = $enquiry_details->email_id->CurrentValue;
			$enquiry_details->email_id->ViewCustomAttributes = "";

			// phone_no
			$enquiry_details->phone_no->ViewValue = $enquiry_details->phone_no->CurrentValue;
			$enquiry_details->phone_no->ViewCustomAttributes = "";

			// name
			$enquiry_details->name->LinkCustomAttributes = "";
			$enquiry_details->name->HrefValue = "";
			$enquiry_details->name->TooltipValue = "";

			// email_id
			$enquiry_details->email_id->LinkCustomAttributes = "";
			$enquiry_details->email_id->HrefValue = "";
			$enquiry_details->email_id->TooltipValue = "";

			// phone_no
			$enquiry_details->phone_no->LinkCustomAttributes = "";
			$enquiry_details->phone_no->HrefValue = "";
			$enquiry_details->phone_no->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($enquiry_details->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$enquiry_details->Row_Rendered();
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
