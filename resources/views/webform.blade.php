<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Bible Places</title>
<style type="text/css">
body {
	font-size:13px;
}
</style>

</head>

<body>

<strong style="text-decoration:underline;color:#F00; font-size:30px;">
    Bible Places
</strong>
<br><br>

<div class="current tab-pane fade" id="tab-horizontal-30" role="tabpanel" aria-labelledby="tab-horizontal-30-tab">
    <fieldset style="border:2px solid; border-color:#162133">
        <form name="form" method="POST" action="{{ url('/api/getplaces') }}">
            <table border="0" width="100%">
                <tr>
                    <td height="30" colspan="2" align="left">
                        <strong style="text-decoration:underline;color:#F00;"> 1 . Get Bible Places [ Development Mode ] </strong><br>
                        <div><strong>API URL:</strong> {{ url('/api/getplaces') }}</div>
                        <div><strong>Method:</strong> POST </div>
                        <div><strong>Content-Type:</strong> application/x-www-form-urlencoded [i.e. x-www-form-urlencoded]</div>
                        <div><strong>API Mode:</strong> Development </div>
                        <div><strong>Notes:</strong> Bible Places list screen. Returns only Active places. Leave search empty to get all places. If data is empty, show the "No Search result found" screen </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <table width="100%" border="0" cellspacing="2" cellpadding="2">
                            <tr style="background-color:#162133; color:#FFF;">
                                <td><strong>Label Name</strong></td>
                                <td><strong>Value</strong></td>
                                <td><strong>Variable Name</strong></td>
                                <td><strong>Mandatory</strong></td>
                                <td><strong>Note</strong></td>
                                <td><strong>Sample</strong></td>
                            </tr>
                            <tr>
                                <td>Search</td>
                                <td><input type="text" name="search" value="" /></td>
                                <td>search</td>
                                <td>No</td>
                                <td>Search places by title</td>
                                <td>Eden</td>
                            </tr>
                            <tr>
                                <td>Testament</td>
                                <td>
                                    <select name="testament">
                                        <option value="all">all</option>
                                        <option value="old">old</option>
                                        <option value="new">new</option>
                                    </select>
                                </td>
                                <td>testament</td>
                                <td>No</td>
                                <td>all (default), old = Old Testaments tab, new = New Testaments tab</td>
                                <td>old</td>
                            </tr>
                            <tr>
                                <td>Page</td>
                                <td><input type="text" name="page" value="1" /></td>
                                <td>page</td>
                                <td>No</td>
                                <td>Page number, starts from 1 (default 1)</td>
                                <td>1</td>
                            </tr>
                            <tr>
                                <td>Per Page</td>
                                <td><input type="text" name="per_page" value="10" /></td>
                                <td>per_page</td>
                                <td>No</td>
                                <td>Items per page, max 50 (default 10)</td>
                                <td>10</td>
                            </tr>
                            <tr>
                                <td colspan="6" align="center"><input type="submit" value="Submit" /></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </form>
    </fieldset>
    <br><br>
</div>