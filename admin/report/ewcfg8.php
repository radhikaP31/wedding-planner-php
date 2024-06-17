<?php

/**
 * PHPMaker 8 configuration file
 */

// Show SQL for debug
define("EW_DEBUG_ENABLED", FALSE); // TRUE to debug

// General
define("EW_IS_WINDOWS", (strtolower(substr(PHP_OS, 0, 3)) === 'win')); // Is Windows OS
define("EW_IS_PHP5", (phpversion() >= "5.0.0")); // Is PHP 5 or later
if (!EW_IS_PHP5) die("This script requires PHP 5. You are running " . phpversion() . ".");
define("EW_PATH_DELIMITER", ((EW_IS_WINDOWS) ? "\\" : "/")); // Physical path delimiter
define("EW_ROOT_RELATIVE_PATH", "."); // Relative path of app root
define("EW_DEFAULT_DATE_FORMAT", "yyyy/mm/dd"); // Default date format
define("EW_DEFAULT_DATE_FORMAT_ID", "5"); // Default date format
define("EW_DATE_SEPARATOR", "/"); // Date separator
define("EW_UNFORMAT_YEAR", 50); // Unformat year
define("EW_PROJECT_NAME", "Wedding Planner"); // Project name
define("EW_RANDOM_KEY", 'eci3yrkctyLQeTXj'); // Random key for encryption
define("EW_PROJECT_STYLESHEET_FILENAME", "phpcss/project1.css"); // Project stylesheet file name
define("EW_CHARSET", ""); // Project charset
define("EW_EMAIL_CHARSET", EW_CHARSET); // Email charset
define("EW_EMAIL_KEYWORD_SEPARATOR", ""); // Email keyword separator
define("EW_COMPOSITE_KEY_SEPARATOR", ","); // Composite key separator
define("EW_HIGHLIGHT_COMPARE", TRUE); // Highlight compare mode, TRUE(case-insensitive)|FALSE(case-sensitive)
define("EW_RECORD_DELIMITER", "\r"); // Record delimiter for Ajax
define("EW_FIELD_DELIMITER", "|"); // Field delimiter for Ajax
define('EW_USE_DOM_XML', ((!function_exists('xml_parser_create') && class_exists("DOMDocument")) || FALSE));
if (!isset($ADODB_OUTP)) $ADODB_OUTP = 'ew_SetDebugMsg';

// Database connection info
define("EW_CONN_HOST", 'localhost');
define("EW_CONN_PORT", 3306);
define("EW_CONN_USER", 'root');
define("EW_CONN_PASS", '');
define("EW_CONN_DB", 'wedding');

// ADODB (Access/SQL Server)
define("EW_CODEPAGE", 0); // Code page

/**
 * Character encoding
 * Note: If you use non English languages, you need to set character encoding
 * for some features. Make sure either iconv functions or multibyte string
 * functions are enabled and your encoding is supported. See PHP manual for
 * details.
 */
define("EW_ENCODING", ""); // Character encoding
define("EW_FILE_SYSTEM_ENCODING", ""); // File system encoding

// Database
define("EW_IS_MSACCESS", FALSE); // Access
define("EW_IS_MSSQL", FALSE); // SQL Server
define("EW_IS_MYSQL", TRUE); // MySQL
define("EW_IS_POSTGRESQL", FALSE); // PostgreSQL
define("EW_IS_ORACLE", FALSE); // Oracle
define("EW_DB_QUOTE_START", "`");
define("EW_DB_QUOTE_END", "`");
define("EW_SELECT_LIMIT", (EW_IS_MYSQL || EW_IS_POSTGRESQL));

/**
 * MySQL charset (for SET NAMES statement, not used by default)
 * Note: Read http://dev.mysql.com/doc/refman/5.0/en/charset-connection.html
 * before using this setting.
 */
define("EW_MYSQL_CHARSET", "");

/**
 * Password (MD5 and case-sensitivity)
 * Note: If you enable MD5 password, make sure that the passwords in your
 * user table are stored as MD5 hash (32-character hexadecimal number) of the
 * clear text password. If you also use case-insensitive password, convert the
 * clear text passwords to lower case first before calculating MD5 hash.
 * Otherwise, existing users will not be able to login. MD5 hash is
 * irreversible, password will be reset during password recovery.
 */
define("EW_ENCRYPTED_PASSWORD", FALSE); // Use encrypted password
define("EW_CASE_SENSITIVE_PASSWORD", FALSE); // Case-sensitive password

/**
 * Remove XSS
 * Note: If you want to allow these keywords, remove them from the following EW_XSS_ARRAY at your own risks.
*/
define("EW_REMOVE_XSS", TRUE);
$EW_XSS_ARRAY = array('javascript', 'vbscript', 'expression', '<applet', '<meta', '<xml', '<blink', '<link', '<style', '<script', '<embed', '<object', '<iframe', '<frame', '<frameset', '<ilayer', '<layer', '<bgsound', '<title', '<base',
'onabort', 'onactivate', 'onafterprint', 'onafterupdate', 'onbeforeactivate', 'onbeforecopy', 'onbeforecut', 'onbeforedeactivate', 'onbeforeeditfocus', 'onbeforepaste', 'onbeforeprint', 'onbeforeunload', 'onbeforeupdate', 'onblur', 'onbounce', 'oncellchange', 'onchange', 'onclick', 'oncontextmenu', 'oncontrolselect', 'oncopy', 'oncut', 'ondataavailable', 'ondatasetchanged', 'ondatasetcomplete', 'ondblclick', 'ondeactivate', 'ondrag', 'ondragend', 'ondragenter', 'ondragleave', 'ondragover', 'ondragstart', 'ondrop', 'onerror', 'onerrorupdate', 'onfilterchange', 'onfinish', 'onfocus', 'onfocusin', 'onfocusout', 'onhelp', 'onkeydown', 'onkeypress', 'onkeyup', 'onlayoutcomplete', 'onload', 'onlosecapture', 'onmousedown', 'onmouseenter', 'onmouseleave', 'onmousemove', 'onmouseout', 'onmouseover', 'onmouseup', 'onmousewheel', 'onmove', 'onmoveend', 'onmovestart', 'onpaste', 'onpropertychange', 'onreadystatechange', 'onreset', 'onresize', 'onresizeend', 'onresizestart', 'onrowenter', 'onrowexit', 'onrowsdelete', 'onrowsinserted', 'onscroll', 'onselect', 'onselectionchange', 'onselectstart', 'onstart', 'onstop', 'onsubmit', 'onunload');

// Session names
define("EW_SESSION_STATUS", EW_PROJECT_NAME . "_status"); // Login status
define("EW_SESSION_USER_NAME", EW_SESSION_STATUS . "_UserName"); // User name
define("EW_SESSION_USER_ID", EW_SESSION_STATUS . "_UserID"); // User ID
define("EW_SESSION_USER_PROFILE", EW_SESSION_STATUS . "_UserProfile"); // User profile
define("EW_SESSION_USER_PROFILE_USER_NAME", EW_SESSION_USER_PROFILE . "_UserName");
define("EW_SESSION_USER_PROFILE_PASSWORD", EW_SESSION_USER_PROFILE . "_Password");
define("EW_SESSION_USER_PROFILE_LOGIN_TYPE", EW_SESSION_USER_PROFILE . "_LoginType");
define("EW_SESSION_USER_LEVEL_ID", EW_SESSION_STATUS . "_UserLevel"); // User Level ID
@define("EW_SESSION_USER_LEVEL", EW_SESSION_STATUS . "_UserLevelValue"); // User Level
define("EW_SESSION_PARENT_USER_ID", EW_SESSION_STATUS . "_ParentUserID"); // Parent User ID
define("EW_SESSION_SYS_ADMIN", EW_PROJECT_NAME . "_SysAdmin"); // System admin
define("EW_SESSION_AR_USER_LEVEL", EW_PROJECT_NAME . "_arUserLevel"); // User Level array
define("EW_SESSION_AR_USER_LEVEL_PRIV", EW_PROJECT_NAME . "_arUserLevelPriv"); // User Level privilege array
define("EW_SESSION_SECURITY", EW_PROJECT_NAME . "_Security"); // Security array
define("EW_SESSION_MESSAGE", EW_PROJECT_NAME . "_Message"); // System message
define("EW_SESSION_FAILURE_MESSAGE", EW_PROJECT_NAME . "_Failure_Message"); // System error message
define("EW_SESSION_SUCCESS_MESSAGE", EW_PROJECT_NAME . "_Success_Message"); // System message
define("EW_SESSION_INLINE_MODE", EW_PROJECT_NAME . "_InlineMode"); // Inline mode

// Language settings
define("EW_LANGUAGE_FOLDER", "phplang/");
$EW_LANGUAGE_FILE = array();
$EW_LANGUAGE_FILE[] = array("en", "", "english.xml");
define("EW_LANGUAGE_DEFAULT_ID", "en");
define("EW_SESSION_LANGUAGE_ID", EW_PROJECT_NAME . "_LanguageId"); // Language ID

// Data types
define("EW_DATATYPE_NUMBER", 1);
define("EW_DATATYPE_DATE", 2);
define("EW_DATATYPE_STRING", 3);
define("EW_DATATYPE_BOOLEAN", 4);
define("EW_DATATYPE_MEMO", 5);
define("EW_DATATYPE_BLOB", 6);
define("EW_DATATYPE_TIME", 7);
define("EW_DATATYPE_GUID", 8);
define("EW_DATATYPE_XML", 9);
define("EW_DATATYPE_OTHER", 10);

// Row types
define("EW_ROWTYPE_VIEW", 1); // Row type view
define("EW_ROWTYPE_ADD", 2); // Row type add
define("EW_ROWTYPE_EDIT", 3); // Row type edit
define("EW_ROWTYPE_SEARCH", 4); // Row type search
define("EW_ROWTYPE_MASTER", 5);  // Row type master record
define("EW_ROWTYPE_AGGREGATEINIT", 6); // Row type aggregate init
define("EW_ROWTYPE_AGGREGATE", 7); // Row type aggregate

// Table parameters
define("EW_TABLE_PREFIX", "||PHPReportMaker||");
define("EW_TABLE_REC_PER_PAGE", "recperpage"); // Records per page
define("EW_TABLE_START_REC", "start"); // Start record
define("EW_TABLE_PAGE_NO", "pageno"); // Page number
define("EW_TABLE_BASIC_SEARCH", "psearch"); // Basic search keyword
define("EW_TABLE_BASIC_SEARCH_TYPE","psearchtype"); // Basic search type
define("EW_TABLE_ADVANCED_SEARCH", "advsrch"); // Advanced search
define("EW_TABLE_SEARCH_WHERE", "searchwhere"); // Search where clause
define("EW_TABLE_WHERE", "where"); // Table where
define("EW_TABLE_WHERE_LIST", "where_list"); // Table where (list page)
define("EW_TABLE_ORDER_BY", "orderby"); // Table order by
define("EW_TABLE_ORDER_BY_LIST", "orderby_list"); // Table order by (list page)
define("EW_TABLE_SORT", "sort"); // Table sort
define("EW_TABLE_KEY", "key"); // Table key
define("EW_TABLE_SHOW_MASTER", "showmaster"); // Table show master
define("EW_TABLE_SHOW_DETAIL", "showdetail"); // Table show detail
define("EW_TABLE_MASTER_TABLE", "mastertable"); // Master table
define("EW_TABLE_DETAIL_TABLE", "detailtable"); // Detail table
define("EW_TABLE_RETURN_URL", "return"); // Return URL
define("EW_TABLE_EXPORT_RETURN_URL", "exportreturn"); // Export return URL
define("EW_TABLE_GRID_ADD_ROW_COUNT", "gridaddcnt"); // Grid add row count

// Audit Trail
define("EW_AUDIT_TRAIL_TO_DATABASE", FALSE); // Write audit trail to DB
define("EW_AUDIT_TRAIL_TABLE_NAME", ""); // Audit trail table name
define("EW_AUDIT_TRAIL_FIELD_NAME_DATETIME", ""); // Audit trail DateTime field name
define("EW_AUDIT_TRAIL_FIELD_NAME_SCRIPT", ""); // Audit trail Script field name
define("EW_AUDIT_TRAIL_FIELD_NAME_USER", ""); // Audit trail User field name
define("EW_AUDIT_TRAIL_FIELD_NAME_ACTION", ""); // Audit trail Action field name
define("EW_AUDIT_TRAIL_FIELD_NAME_TABLE", ""); // Audit trail Table field name
define("EW_AUDIT_TRAIL_FIELD_NAME_FIELD", ""); // Audit trail Field field name
define("EW_AUDIT_TRAIL_FIELD_NAME_KEYVALUE", ""); // Audit trail Key Value field name
define("EW_AUDIT_TRAIL_FIELD_NAME_OLDVALUE", ""); // Audit trail Old Value field name
define("EW_AUDIT_TRAIL_FIELD_NAME_NEWVALUE", ""); // Audit trail New Value field name

// Security
define("EW_ADMIN_USER_NAME", ""); // Administrator user name
define("EW_ADMIN_PASSWORD", ""); // Administrator password
define("EW_USE_CUSTOM_LOGIN", TRUE); // Use custom login

// User level constants
define("EW_USER_LEVEL_COMPAT", TRUE); // Use old User Level values. Comment out to use new User Level values (separate values for View/Search).
define("EW_ALLOW_ADD", 1); // Add
define("EW_ALLOW_DELETE", 2); // Delete
define("EW_ALLOW_EDIT", 4); // Edit
@define("EW_ALLOW_LIST", 8); // List
if (defined("EW_USER_LEVEL_COMPAT")) {
	define("EW_ALLOW_VIEW", 8); // View
	define("EW_ALLOW_SEARCH", 8); // Search
} else {
	define("EW_ALLOW_VIEW", 32); // View
	define("EW_ALLOW_SEARCH", 64); // Search
}
@define("EW_ALLOW_REPORT", 8); // Report
@define("EW_ALLOW_ADMIN", 16); // Admin

// Hierarchical User ID
@define("EW_USER_ID_IS_HIERARCHICAL", TRUE); // Change to FALSE to show one level only

// Use subquery for master/detail
define("EW_USE_SUBQUERY_FOR_MASTER_USER_ID", FALSE);

// User table filters
// User Profile Constants

define("EW_USER_PROFILE_KEY_SEPARATOR", "");
define("EW_USER_PROFILE_FIELD_SEPARATOR", "");
define("EW_USER_PROFILE_SESSION_ID", "SessionID");
define("EW_USER_PROFILE_LAST_ACCESSED_DATE_TIME", "LastAccessedDateTime");
define("EW_USER_PROFILE_SESSION_TIMEOUT", 20);
define("EW_USER_PROFILE_LOGIN_RETRY_COUNT", "LoginRetryCount");
define("EW_USER_PROFILE_LAST_BAD_LOGIN_DATE_TIME", "LastBadLoginDateTime");
define("EW_USER_PROFILE_MAX_RETRY", 3);
define("EW_USER_PROFILE_RETRY_LOCKOUT", 20);
define("EW_USER_PROFILE_LAST_PASSWORD_CHANGED_DATE", "LastPasswordChangedDate");
define("EW_USER_PROFILE_PASSWORD_EXPIRE", 90);

// Email
define("EW_EMAIL_COMPONENT", strtoupper("PHP"));
define("EW_SMTP_SERVER", "localhost"); // SMTP server
define("EW_SMTP_SERVER_PORT", 25); // SMTP server port
define("EW_SMTP_SERVER_USERNAME", ""); // SMTP server user name
define("EW_SMTP_SERVER_PASSWORD", ""); // SMTP server password
define("EW_SENDER_EMAIL", ""); // Sender email address
define("EW_RECIPIENT_EMAIL", ""); // Recipient email address
define("EW_MAX_EMAIL_RECIPIENT", 3);
define("EW_MAX_EMAIL_SENT_COUNT", 3);
define("EW_EXPORT_EMAIL_COUNTER", EW_SESSION_STATUS . "_EmailCounter");

// File upload
define("EW_UPLOAD_DEST_PATH", ""); // Upload destination path (relative to app root)
define("EW_UPLOAD_ALLOWED_FILE_EXT", "gif,jpg,jpeg,bmp,png,doc,xls,pdf,zip"); // Allowed file extensions
define("EW_IMAGE_ALLOWED_FILE_EXT", "gif,jpg,png,bmp"); // Allowed file extensions for images
define("EW_MAX_FILE_SIZE", 2000000); // Max file size
define("EW_THUMBNAIL_DEFAULT_WIDTH", 0); // Thumbnail default width
define("EW_THUMBNAIL_DEFAULT_HEIGHT", 0); // Thumbnail default height
define("EW_THUMBNAIL_DEFAULT_QUALITY", 75); // Thumbnail default qualtity (JPEG)
define("EW_UPLOADED_FILE_MODE", 0666); // Uploaded file mode
define("EW_UPLOAD_TMP_PATH", ""); // User upload temp path (relative to app root) e.g. "tmp/"

// Audit trail
define("EW_AUDIT_TRAIL_PATH", ""); // Audit trail path (relative to app root)

// Export records
define("EW_EXPORT_ALL", TRUE); // Export all records
define("EW_XML_ENCODING", "utf-8"); // Encoding for Export to XML
define("EW_EXPORT_ORIGINAL_VALUE", FALSE);
define("EW_EXPORT_FIELD_CAPTION", FALSE); // TRUE to export field caption
define("EW_EXPORT_CSS_STYLES", TRUE); // TRUE to export CSS styles
define("EW_EXPORT_MASTER_RECORD", TRUE); // TRUE to export master record
define("EW_EXPORT_MASTER_RECORD_FOR_CSV", FALSE); // TRUE to export master record for CSV

// Use token in URL (reserved, not used, do NOT change!)
define("EW_USE_TOKEN_IN_URL", FALSE);

// Use ILIKE for PostgreSql
define("EW_USE_ILIKE_FOR_POSTGRESQL", TRUE);

// Use collation for MySQL
define("EW_LIKE_COLLATION_FOR_MYSQL", "");

/**
 * Search multi value option
 * 1 - no multi value
 * 2 - AND all multi values
 * 3 - OR all multi values
*/
define("EW_SEARCH_MULTI_VALUE_OPTION", 3);

// Validate option
define("EW_CLIENT_VALIDATE", TRUE);
define("EW_SERVER_VALIDATE", FALSE);

// Blob field byte count for hash value calculation
define("EW_BLOB_FIELD_BYTE_COUNT", 200);

// Auto suggest max entries
define("EW_AUTO_SUGGEST_MAX_ENTRIES", 10);

// Checkbox and radio button groups
define("EW_ITEM_TEMPLATE_CLASSNAME", "ewTemplate");
define("EW_ITEM_TABLE_CLASSNAME", "ewItemTable");

/**
 * Numeric and monetary formatting options
 * Set EW_USE_DEFAULT_LOCALE to TRUE to override localeconv and use the
 * following constants for ew_FormatCurrency/Number/Percent functions
 * Also read http://www.php.net/localeconv for description of the constants
*/
@define("EW_USE_DEFAULT_LOCALE", FALSE);
@define("DEFAULT_DECIMAL_POINT", ".");
@define("DEFAULT_THOUSANDS_SEP", ",");
@define("DEFAULT_CURRENCY_SYMBOL", "$");
@define("DEFAULT_MON_DECIMAL_POINT", ".");
@define("DEFAULT_MON_THOUSANDS_SEP", ",");
@define("DEFAULT_POSITIVE_SIGN", "");
@define("DEFAULT_NEGATIVE_SIGN", "-");
@define("DEFAULT_FRAC_DIGITS", 2);
@define("DEFAULT_P_CS_PRECEDES", TRUE);
@define("DEFAULT_P_SEP_BY_SPACE", FALSE);
@define("DEFAULT_N_CS_PRECEDES", TRUE);
@define("DEFAULT_N_SEP_BY_SPACE", FALSE);
@define("DEFAULT_P_SIGN_POSN", 3);
@define("DEFAULT_N_SIGN_POSN", 3);

// Cookies
define("EW_COOKIE_EXPIRY_TIME", time() + 365*24*60*60); // Change cookie expiry time here

/**
 * Time zone (Note: Requires PHP 5 >= 5.1.0)
 * Read http://www.php.net/date_default_timezone_set for details
 * and http://www.php.net/timezones for supported time zones
*/
if (function_exists("date_default_timezone_set"))
	date_default_timezone_set("GMT"); // Note: Change the timezone_identifier here

//
// Global variables
//

if (!isset($conn)) {

	// Common objects
	$conn = NULL; // Connection
	$Page = NULL; // Page
	$Table = NULL; // Main table
	$MasterPage = NULL; // Master page
	$MasterTable = NULL; // Master table
	$Language = NULL; // Language
	$Security = NULL; // Security
	$UserProfile = NULL; // User profile
	$objForm = NULL; // Form

	// Current language
	$gsLanguage = "";

	// Used by ValidateForm/ValidateSearch
	$gsFormError = ""; // Form error message
	$gsSearchError = ""; // Search form error message

	// Used by *master.php
	$gsMasterReturnUrl = "";

	// Used by header.php, export checking
	$gsExport = "";
	$gsExportFile = "";

	// Email error message
	$gsEmailErrDesc = "";

	// Debug message
	$gsDebugMsg = "";

	// Debug timer
	$gTimer = NULL;

	// Keep temp images name for PDF export for delete
	$gTmpImages = array();
}
?>
<?php
define("EW_PDF_STYLESHEET_FILENAME", ""); // export PDF CSS styles
?>
