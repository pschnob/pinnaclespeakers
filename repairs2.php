<?php
$name = $_REQUEST['name'] ;
$email = $_REQUEST['email'] ;
$phone1 = $_REQUEST['phone1'] ;
$phone2 = $_REQUEST['phone2'] ;
$address = $_REQUEST['address'] ;
$address2 = $_REQUEST['address2'] ;
$city = $_REQUEST['city'] ;
$state = $_REQUEST['state'] ;
$zip = $_REQUEST['zip'] ;
$model = $_REQUEST['model'] ;
$serial = $_REQUEST['serial'] ;
$date = $_REQUEST['date'] ;
$dealer = $_REQUEST['dealer'] ;
$description = $_REQUEST['description'] ;

if (preg_match("/cc:/", $name) || 
	preg_match("/CC:/", $name) || 
	preg_match("/\\\\n/", $name) ||
	preg_match("/\\\\r/", $name) ||  
	preg_match("/\\\\n/", $email) || 
	preg_match("/\\\\r/", $email) || 
	preg_match("/cc:/", $email) || 
	preg_match("/CC:/", $email) || 
	preg_match("/cc:/", $phone1) ||
	preg_match("/CC:/", $phone1) ||
	preg_match("/cc:/", $phone2) ||
	preg_match("/CC:/", $phone2) ||	
	preg_match("/cc:/", $address) ||
	preg_match("/CC:/", $address) ||
	preg_match("/\\\\r/", $address) || 
	preg_match("/\\\\n/", $address) ||
	preg_match("/cc:/", $address2) ||
	preg_match("/CC:/", $address2) ||
	preg_match("/\\\\r/", $address2) || 
	preg_match("/\\\\n/", $address2) ||
	preg_match("/:\/\//", $address) ||
	preg_match("/:\/\//", $address2) ||
	preg_match("/http/", $address) ||
	preg_match("/http/", $address2) ||
	preg_match("/http/", $phone) ||
	preg_match("/http/", $phone2) ||
	preg_match("/http/", $name) ||
	preg_match("/http/", $email) ||
	preg_match("/http/", $city) ||
	preg_match("/http/", $model) ||
	preg_match("/http/", $dealer)) {
	die("You have entered illegal characters that are common among spammers. Please revise your form entries to exclude characters such as backslashes and colons, and URL data. Thank you.");

}

else {

  require_once('recaptchalib.php');
  $privatekey = "6LcSNL4SAAAAABmhNQTHbZ6nPx5RD1OZrGQSqlVD";
  $resp = recaptcha_check_answer ($privatekey,
                                $_SERVER["REMOTE_ADDR"],
                                $_POST["recaptcha_challenge_field"],
                                $_POST["recaptcha_response_field"]);

  if (!$resp->is_valid) {
    
	echo <<<EOF

	<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<HTML>
<HEAD>
<TITLE>Repair Department Contact Form</TITLE>
  
<META NAME="description" CONTENT="Pinnacle Speakers">
<META NAME="keywords" CONTENT="Pinnacle Speakers">
<META HTTP-EQUIV="EXPIRES" CONTENT="0">
<META HTTP-EQUIV="PRAGMA" CONTENT="no-cache">
<META NAME="author" CONTENT="Back Nine Graphics">
<link rel="shortcut icon" href="/images/wcspkrvsm.ico" />

<LINK TYPE="text/css" REL="stylesheet" HREF="style/pinnacle.css">


<script language=JavaScript>
<!--
//Disable right mouse click Script
//By Maximus (maximus@nsimail.com) w/ mods by DynamicDrive
//For full source code, visit http://www.dynamicdrive.com
var message="Copyright © Pinnacle Speakers, All Rights Reserved";
///////////////////////////////////
function clickIE4(){
if (event.button==2){
alert(message);
return false;
}
}
function clickNS4(e){
if (document.layers||document.getElementById&&!document.all){
if (e.which==2||e.which==3){
alert(message);
return false;
}
}
}
if (document.layers){
document.captureEvents(Event.MOUSEDOWN);
document.onmousedown=clickNS4;
}
else if (document.all&&!document.getElementById){
document.onmousedown=clickIE4;
}
document.oncontextmenu=new Function("alert(message);return false")
// --> 
</script>


<SCRIPT LANGUAGE="JAVASCRIPT" TYPE="TEXT/JAVASCRIPT">

<!-- hide


function openWin(url, name)
{
 popupWin = window.open(url, name, "resizable,width=530,height=500");
}



// done hiding -->


</SCRIPT>

<SCRIPT LANGUAGE="JAVASCRIPT" TYPE="TEXT/JAVASCRIPT">

<!--

function nav(s)

{

var nav_link = s.options[s.selectedIndex].value;

window.top.location.href = nav_link;

s.selectedIndex=0;

}

//-->

</SCRIPT>


<SCRIPT LANGUAGE="JavaScript" TYPE="text/javascript">
var img_home = "images/";

if (document.images) 

{            

    home_on = new Image();   
    home_on.src = img_home + "menu_home_on.gif";

    home_off = new Image();   
    home_off.src = img_home + "menu_home_off.gif"; 

    products_on = new Image();   
    products_on.src = img_home + "menu_products_on.gif";

    products_off = new Image();   
    products_off.src = img_home + "menu_products_off.gif"; 

    technology_on = new Image();   
    technology_on.src = img_home + "menu_technology_on.gif";

    technology_off = new Image();   
    technology_off.src = img_home + "menu_technology_off.gif"; 

    buy_on = new Image();   
    buy_on.src = img_home + "menu_buy_on.gif";

    buy_off = new Image();   
    buy_off.src = img_home + "menu_buy_off.gif"; 
 
    reviews_on = new Image();   
    reviews_on.src = img_home + "menu_reviews_on.gif";

    reviews_off = new Image();   
    reviews_off.src = img_home + "menu_reviews_off.gif";
    
    about_on = new Image();   
    about_on.src = img_home + "menu_about_on.gif";

    about_off = new Image();   
    about_off.src = img_home + "menu_about_off.gif"; 
 
    support_on = new Image();   
    support_on.src = img_home + "menu_support_on.gif";

    support_off = new Image();   
    support_off.src = img_home + "menu_support_off.gif";

 
}

function imgOn(imgName) 
{

if (document.images) 

	{	
		document[imgName].src = eval(imgName + "_on.src");	
	}
}

function imgOff(imgName) 
{	

if (document.images) 

   	{
        document[imgName].src = eval(imgName + "_off.src");        
   	}
} 
</SCRIPT>
<script type="text/javascript">


function maxlength(obj){
var maxlength=obj.getAttribute? parseInt(obj.getAttribute("maxlength")) : ""
if (obj.getAttribute && obj.value.length>maxlength)
obj.value=obj.value.substring(0,maxlength)
}

</script>

</HEAD>
<BODY BGCOLOR="#FFCC66" LINK="#1B1464" ALINK="#9FB9D3" VLINK="#9FB9D3" TOPMARGIN="0" LEFTMARGIN="0" MARGINWIDTH="0" MARGINHEIGHT="0">

<CENTER>



<TABLE BORDER="0" CELLSPACING="0" CELLPADDING="0" WIDTH="960">



<!--header-->
  <tbody>
    <tr valign="top">
      <td align="center">
      <table border="0" cellpadding="0" cellspacing="0" width="954">
        <tbody>
          <tr valign="top">
            <td width="10"><img src="images/header_left.gif" alt="" height="110" width="10"></td>
            <td bgcolor="#000000" width="283" align="center"><a href="http://www.pinnaclespeakers.com"><img src="images/header_logo.jpg" alt="" border="0" height="110" width="253"></a></td>
            <td bgcolor="#000000" width="681" valign="middle"><p align="justify" class="copy" style="margin-left:30px;margin-right:55px;"><font color="#BEBE8F">
            <b>Pinnacle Speakers, a unique family owned and operated business since 1976, designs and manufactures speakers famous for their sterling sound. Our products combine superior technologies with artistic expertise, supported by extended warranties, the longest of any major speaker brand. We are proud to provide a personal service philosophy that's unprecedented in these times, and in this highly automated world.</b></font></p></td>
            <td width="10"><img src="images/header_right.gif" alt="" height="110" width="10"></td>
          </tr>
        </tbody>
      </table>
      </td>
    </tr>
<!--/header-->
<!--menu--><tr valign="top">
      <td align="center">
      <table border="0" cellpadding="0" cellspacing="0" width="940">
        <tbody>
          <tr valign="top">
			<td width="135"><img src="images/menu_left2.gif" alt="" height="30" width="135"></td>
            <td> <a href="index.html" onmouseover="imgOn('home')"
 onmouseout="imgOff('home')"><img
 src="images/menu_home_off.gif" alt="" name="home" border="0"
 height="30" width="54"></a></td>
            <td><a href="products.html" onmouseover="imgOn('products')"
 onmouseout="imgOff('products')"><font face="Verdana"><img src="images/menu_products_off.gif"
 alt="" name="products" border="0" height="30" width="83"></font></a></td>
            <td><a href="technology.html"
 onmouseover="imgOn('technology')" onmouseout="imgOff('technology')"><img
 src="images/menu_technology_off.gif" alt="" name="technology"
 border="0" height="30" width="98"></a></td>
            <td><a href="buy.html" onmouseover="imgOn('buy')"
 onmouseout="imgOff('buy')"><img src="images/menu_buy_off.gif" alt=""
 name="buy" border="0" height="30" width="112"></a></td>
            <td><a href="reviews.html" onmouseout="imgOff('reviews')" onmouseover="imgOn('reviews')">
			<img src="images/menu_reviews_off.gif"
 alt="" name="reviews" border="0" height="30" width="75"></a></td>
            <td><a href="about.html" onmouseover="imgOn('about')"
 onmouseout="imgOff('about')"><img src="images/menu_about_off.gif"
 alt="" name="about" border="0" height="30" width="123"></a></td>
            <td><a href="support.html"><img
 src="images/menu_support.gif" alt="" name="support" border="0"
 height="30" width="125"></a></td>
            <td width="135"><img src="images/menu_right2.gif" alt="" height="30" width="135"></td>
          </tr>
        </tbody>
      </table>
      </td>
    </tr>
<!--/menu-->



<!--body-->

<TR VALIGN="TOP"><TD>
<TABLE BORDER="0" CELLSPACING="0" CELLPADDING="0" WIDTH="100%">
<TR VALIGN="TOP">
<TD COLSPAN="3">
<IMG SRC="images/body_top.gif" ALT="" WIDTH="100%" HEIGHT="15"></TD>
</TR>
<TR VALIGN="TOP">
<TD BACKGROUND="images/body_left2.gif" width="13">
<IMG SRC="images/spacer.gif" ALT="" WIDTH="10" HEIGHT="5"></TD>
<TD BGCOLOR="#FFFFFF" width="934"><IMG SRC="images/spacer.gif" ALT="" WIDTH="100%" HEIGHT="1">
<!--guts--><center>
            <table border="0" style="padding-left:70px" height="512" width="700">
              <tbody>
                <tr valign="top">
                  <td height="496">
					<font class="copy"><h2>Repair Department Contact Form:</h2></font>
EOF;
echo <<<EOF
					 <font face="verdana" color="#FF0000">*The CAPTCHA text was entered incorrectly. Please retry.</font><br>
				     <FORM action="repairs2.php" method="POST">
					   <p>
					   <table>
					    <tr>
						 <td style="text-align:right;">
						<LABEL for="name"><font class="copy" size="3">Name: </font></LABEL></td><td>
						<INPUT type="text" name="name" value="$name" maxlength="50"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="email"><font class="copy" size="3">Email Address: </font></LABEL></td><td>
						<INPUT type="text" name="email" value="$email" maxlength="50"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="phone1"><font class="copy" size="3">Main Phone #: </font></LABEL></td><td>
						<INPUT type="text" name="phone1" value="$phone1" maxlength="50"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="phone2"><font class="copy" size="3">Alternate Phone: </font></LABEL></td><td>
						<INPUT type="text" name="phone2" value="$phone2" maxlength="50"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="address"><font class="copy" size="3">Shipping Address: </font></LABEL></td><td>
						<INPUT type="text" name="address" value="$address" maxlength="50"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="address2"><font class="copy" size="3">Address 2: </font></LABEL></td><td>
						<INPUT type="text" name="address2" value="$address2" maxlength="50"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="city"><font class="copy" size="3">City: </font></LABEL></td><td>
						<INPUT type="text" name="city" value="$city" maxlength="30"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="State"><font class="copy" size="3">US State/CA Province: </font></LABEL></td><td>
						<SELECT name="state">
						<option value="$state">$state</option> 
						</select><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="zip"><font class="copy" size="3">Zip Code: </font></LABEL></td><td>
						<INPUT type="text" name="zip" value="$zip" maxlength="10"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="model"><font class="copy" size="3">Speaker Model: </font></LABEL></td><td>
						<INPUT type="text" name="model" value="$model" maxlength="20"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="serial"><font class="copy" size="3">Serial Number: </font></LABEL></td><td>
						<INPUT type="text" name="serial" value="$serial" maxlength="20"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="date"><font class="copy" size="3">Date of Purchase: </font></LABEL></td><td>
						<INPUT type="text" name="date" value="$date" maxlength="20"><BR></td></tr><tr><td style="text-align:right;">
						<LABEL for="dealer"><font class="copy" size="3">Dealer: </font></label></td><td>
						<INPUT type="text" name="dealer" value="$dealer" maxlength="20">
						<BR></td></tr><tr><td style="text-align:right;">

						<label for="description"><font class="copy" size="3">Description of problem: </font></LABEL></td><td>
						<textarea name="description" cols="50" rows="5" maxlength="300" onkeyup="return maxlength(this)">$description</textarea>
						<br><font class="copy" size="3">*300 Characters Maximum</font></td></tr>
						<tr><td></td><td>
EOF;
						 require_once('recaptchalib.php');
  $publickey = "6LcSNL4SAAAAAKTqDv4KgTTpqLaHpz6HcVC9-frN"; // you got this from the signup page
  echo recaptcha_get_html($publickey);
						
  echo <<<EOF
						<br>
						<input type="submit" name="submit" value="Submit">&nbsp;<input type="reset">
						</td></tr></table>
				     </FORM>
				  </td>
				</tr>
			</table>  </center>
				 

</TD>
<TD BACKGROUND="images/body_right2.gif" width="13"><IMG SRC="images/spacer.gif" ALT="" WIDTH="13" HEIGHT="10"></TD>
</TR>
<TR VALIGN="TOP">
<TD COLSPAN="3"><IMG SRC="images/body_bottom.gif" ALT="" WIDTH="100%" HEIGHT="17"></TD>
</TR>

</TABLE>

</TD></TR>


<!--/body-->

<!--footer-->

<TR VALIGN="TOP"><TD>
<CENTER>
<TABLE CELLPADDING="0" CELLSPACING="0" BORDER="0" WIDTH="500">

<!--quickselect-->
<TR><TD><IMG SRC="images/spacer.gif" ALT="" WIDTH="1" HEIGHT="25" BORDER="0"></TD></TR>
<TR><TD><CENTER>
<FORM><!--webbot bot="Include" U-Include="quickselect.html" TAG="BODY" startspan -->
<!--quickselect-->
<CENTER>
<FORM><SELECT SIZE="1" ONCHANGE="nav(this);" NAME="quickmenu">
<OPTION SELECTED>More Products...</OPTION>
<OPTION>   -------------------   </OPTION>
<OPTION VALUE="bdseriesii.html">Black Diamond Series II</OPTION>
<OPTION VALUE="waferseries.html">Wafer Onwall Series</OPTION>
<OPTION VALUE="soundbars.html">Front Row</OPTION>
<OPTION VALUE="microburst.html">Microburst Series</OPTION>
<OPTION VALUE="soundbars.html">Theater One</OPTION>
<OPTION VALUE="s-fit_series.html">S-Fit Collection</OPTION>
<OPTION VALUE="subsonixseries.html">SubSonix Series</OPTION>
<OPTION VALUE="quantum.html">Quantum Series</OPTION>
<OPTION VALUE="frc.html">Front Row Center</OPTION>

<option value="subwoofers.html">SUBcompact Subwoofer Series</option>
<option value="subwoofers.html#VPSub">Value Powered Subwoofer Series</option>

<OPTION VALUE="inwall_ceiling.html">Wafer In-Wall/In-Ceiling Series</OPTION>
<OPTION VALUE="inwall_ceiling.html">Kevlar In-Wall/In-Ceiling Series</OPTION>
<option value="inwall_ceiling.html">CM/PM In-Wall/In-Ceiling Series</option>

<OPTION VALUE="outdoor.html">Atlantis Series</OPTION> 
<OPTION>   -------------------   </OPTION>
<OPTION VALUE="mainchannel.html">Main Channel </OPTION>
<OPTION VALUE="centerchannel.html">Center Channel</OPTION>
<OPTION VALUE="soundbars.html">Soundbars</OPTION>
<OPTION VALUE="surrounds.html">Surrounds</OPTION>
<OPTION VALUE="subwoofers.html">Powered Subwoofers </OPTION>
<OPTION VALUE="systems.html">Systems</OPTION>
<OPTION VALUE="inwall_ceiling.html">In-Wall &amp; Ceiling Speakers</OPTION>
<OPTION VALUE="outdoor.html">Outdoor Speakers</OPTION>
<OPTION VALUE="archived.html">Archived Designs</OPTION>
<OPTION>   -------------------   </OPTION>
<OPTION VALUE="index.html">Home</OPTION>
<OPTION VALUE="products.html">Products</OPTION>

<OPTION VALUE="buy.html">Where To Buy</OPTION>
<OPTION VALUE="reviews.html">Reviews</OPTION>
<OPTION VALUE="about.html">About Pinnacle</OPTION>
<OPTION VALUE="support.html">Support</OPTION>
</SELECT></FORM>
</CENTER>
<!--/quickselect-->

<!--webbot bot="Include" i-checksum="49650" endspan -->
</FORM>
</CENTER></TD></TR>
<!--/quickselect-->

<!--disclaimer-->
<TR><TD><CENTER>
	<!--webbot bot="Include" U-Include="copyright.html" TAG="BODY" startspan -->

<p align="center"><FONT CLASS="disclaimer"><B>© 1997-2016Pinnacle Speakers, All Rights Reserved </B><BR>COPYRIGHT NOTICE: Pinnacle<sup>&reg;</sup> Speakers owns the  copyrights to the content of this website which includes photographs, descriptive copy, tradenames, logos, layouts etc. Any unauthorized use of this material is an infringement of our copyrights and we will protect our copyrights to the fullest extent of the law.</FONT></p>

<!--webbot bot="Include" i-checksum="42101" endspan --></CENTER></TD></TR><TR><TD><IMG SRC="images/spacer.gif" ALT="" WIDTH="1" HEIGHT="50" BORDER="0"></TD></TR>
<!--/disclaimer-->

</TABLE>
</CENTER>
<!--/footer-->

</TD></TR></TABLE>

</CENTER>
</BODY>
</HTML>

EOF;
	
   
} 
else {

$to = "collin@pinnaclespeakers.com";
$subject = "Customer repair inquiry from: $name";
$body = "Name: $name\nEmail: $email\nPhone: $phone1\nAlt Phone: $phone2\nAddress: $address\nAddress 2: $address2\nCity: $city\nState: $state\nZip: $zip\nModel: $model\nSerial: $serial\nPurchase Date: $date\nDealer: $dealer\nDescription of Problem: $description";
$body = wordwrap($body, 70);
mail($to, $subject, $body); 

echo <<<EOF
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<HTML>
<HEAD>
<meta http-equiv="Content-Language" content="en-us">
<TITLE>Your Repair Inquiry Has Been Submitted</TITLE>
  <link rel="shortcut icon" href="/images/wcspkrvsm.ico" />
  <META NAME="description" CONTENT="Pinnacle Speakers">
<META NAME="keywords" CONTENT="Pinnacle Speakers">
<META http-equiv="refresh" content="9;URL=http://www.pinnaclespeakers.com/products.html" >
<META HTTP-EQUIV="EXPIRES" CONTENT="0">
<META HTTP-EQUIV="PRAGMA" CONTENT="no-cache">
<META NAME="author" CONTENT="Back Nine Graphics">

<LINK TYPE="text/css" REL="stylesheet" HREF="style/pinnacle.css">

<script language=JavaScript>
<!--
//Disable right mouse click Script
//By Maximus (maximus@nsimail.com) w/ mods by DynamicDrive
//For full source code, visit http://www.dynamicdrive.com
var message="Copyright © Pinnacle Speakers, All Rights Reserved";
///////////////////////////////////
function clickIE4(){
   if (event.button==2){
      alert(message);
      return false;
   }
}
function clickNS4(e){
   if (document.layers||document.getElementById&&!document.all){
      if (e.which==2||e.which==3){
         alert(message);
         return false;
      }
   }
}
if (document.layers){
   document.captureEvents(Event.MOUSEDOWN);
   document.onmousedown=clickNS4;
}
else if (document.all&&!document.getElementById){
   document.onmousedown=clickIE4;
}
document.oncontextmenu=new Function("alert(message);return false")
// --> 
</script>


<SCRIPT LANGUAGE="JAVASCRIPT" TYPE="TEXT/JAVASCRIPT">
<!-- hide
function openWin(url, name)
{
 popupWin = window.open(url, name, "resizable,width=530,height=500");
}
// done hiding -->
</SCRIPT>

<SCRIPT LANGUAGE="JAVASCRIPT" TYPE="TEXT/JAVASCRIPT">

<!--

function nav(s)

{

var nav_link = s.options[s.selectedIndex].value;

window.top.location.href = nav_link;

s.selectedIndex=0;

}

//-->

</SCRIPT>


<SCRIPT LANGUAGE="JavaScript" TYPE="text/javascript">
var img_home = "images/";

if (document.images) 

{            

    home_on = new Image();   
    home_on.src = img_home + "menu_home_on.gif";

    home_off = new Image();   
    home_off.src = img_home + "menu_home_off.gif"; 

    products_on = new Image();   
    products_on.src = img_home + "menu_products_on.gif";

    products_off = new Image();   
    products_off.src = img_home + "menu_products_off.gif"; 

    technology_on = new Image();   
    technology_on.src = img_home + "menu_technology_on.gif";

    technology_off = new Image();   
    technology_off.src = img_home + "menu_technology_off.gif"; 

    buy_on = new Image();   
    buy_on.src = img_home + "menu_buy_on.gif";

    buy_off = new Image();   
    buy_off.src = img_home + "menu_buy_off.gif"; 
 
    reviews_on = new Image();   
    reviews_on.src = img_home + "menu_reviews_on.gif";

    reviews_off = new Image();   
    reviews_off.src = img_home + "menu_reviews_off.gif";
    
    about_on = new Image();   
    about_on.src = img_home + "menu_about_on.gif";

    about_off = new Image();   
    about_off.src = img_home + "menu_about_off.gif"; 
 
    support_on = new Image();   
    support_on.src = img_home + "menu_support_on.gif";

    support_off = new Image();   
    support_off.src = img_home + "menu_support_off.gif";

 
}

function imgOn(imgName) 
{

if (document.images) 

	{	
		document[imgName].src = eval(imgName + "_on.src");	
	}
}

function imgOff(imgName) 
{	

if (document.images) 

   	{
        document[imgName].src = eval(imgName + "_off.src");        
   	}
} 
</SCRIPT>

</HEAD>
<BODY BGCOLOR="#FFCC66" LINK="#1B1464" ALINK="#9FB9D3" VLINK="#9FB9D3" TOPMARGIN="0" LEFTMARGIN="0" MARGINWIDTH="0" MARGINHEIGHT="0">

<CENTER>



<TABLE BORDER="0" CELLSPACING="0" CELLPADDING="0" WIDTH="960px">



<!--header-->
  <tbody>
    <tr valign="top">
      <td align="center">
      <table border="0" cellpadding="0" cellspacing="0" width="954">
        <tbody>
          <tr valign="top">
            <td width="10"><img src="images/header_left.gif" alt="" height="110" width="10"></td>
            <td bgcolor="#000000" width="283" align="center"><a href="http://www.pinnaclespeakers.com"><img src="images/header_logo.jpg" alt="" border="0" height="110" width="253"></a></td>
            <td bgcolor="#000000" width="681" valign="middle"><p align="justify" class="copy" style="margin-left:30px;margin-right:55px;"><font color="#BEBE8F">
            <b>Pinnacle Speakers, a unique family owned and operated business since 1976, designs and manufactures speakers famous for their sterling sound. Our products combine superior technologies with artistic expertise, supported by extended warranties, the longest of any major speaker brand. We are proud to provide a personal service philosophy that's unprecedented in these times, and in this highly automated world.</b></font></p></td>
            <td width="10"><img src="images/header_right.gif" alt="" height="110" width="10"></td>
          </tr>
        </tbody>
      </table>
      </td>
    </tr>
<!--/header-->
<!--menu--><tr valign="top">
      <td align="center">
      <table border="0" cellpadding="0" cellspacing="0" width="940">
        <tbody>
          <tr valign="top">
			<td width="135"><img src="images/menu_left2.gif" alt="" height="30" width="135"></td>
            <td> <a href="index.html" onmouseover="imgOn('home')"
 onmouseout="imgOff('home')"><img
 src="images/menu_home_off.gif" alt="" name="home" border="0"
 height="30" width="54"></a></td>
            <td><a href="products.html"><img src="images/menu_products.gif"
 alt="" name="products" border="0" height="30" width="83"></a></td>
            <td><a href="technology.html"
 onmouseover="imgOn('technology')" onmouseout="imgOff('technology')"><img
 src="images/menu_technology_off.gif" alt="" name="technology"
 border="0" height="30" width="98"></a></td>
            <td><a href="buy.html" onmouseover="imgOn('buy')"
 onmouseout="imgOff('buy')"><img src="images/menu_buy_off.gif" alt=""
 name="buy" border="0" height="30" width="112"></a></td>
            <td><a href="reviews.html" onmouseout="imgOff('reviews')" onmouseover="imgOn('reviews')">
			<img src="images/menu_reviews_off.gif"
 alt="" name="reviews" border="0" height="30" width="75"></a></td>
            <td><a href="about.html" onmouseover="imgOn('about')"
 onmouseout="imgOff('about')"><img src="images/menu_about_off.gif"
 alt="" name="about" border="0" height="30" width="123"></a></td>
            <td><a href="support.html" onmouseover="imgOn('support')"
 onmouseout="imgOff('support')"><img src="images/menu_support_off.gif"
 alt="" name="support" border="0" height="30" width="125"></a></td>
            <td width="135"><img src="images/menu_right2.gif" alt="" height="30" width="135"></td>
          </tr>
        </tbody>
      </table>
      </td>
    </tr>
<!--/menu-->


<!--body-->

<TR VALIGN="TOP"><TD>

<TABLE BORDER="0" CELLSPACING="0" CELLPADDING="0" WIDTH="100%">
<TR VALIGN="TOP"><TD COLSPAN="3"><IMG SRC="images/body_top.gif" ALT="" WIDTH="100%" HEIGHT="15"></TD></TR>
<TR VALIGN="TOP"><TD BACKGROUND="images/body_left2.gif" width="13"><IMG SRC="images/spacer.gif" ALT="" WIDTH="13" HEIGHT="10"></TD>
<TD BGCOLOR="#FFFFFF" width="934">

<!--guts-->

<TABLE BORDER="0" CELLSPACING="0" CELLPADDING="0" WIDTH="100%">
<TR VALIGN="TOP"><TD COLSPAN="3"><IMG SRC="images/spacer.gif" ALT="" WIDTH="100%" HEIGHT="1">
<p align="center"><b><font class="copy">Your case has been submitted to our Repair Department for review.<br>
<br>You will receive a response by email or phone from our technician within the next 1-2 business days.</font></b></p>
<p align="center"><font class="copy">If you are not redirected momentarily, <a href="../products.html">please click here.</a></font></p>

<br>
<br>
</TD></TR>


</TABLE>

<!--/guts-->

</TD><TD BACKGROUND="images/body_right2.gif" width="13"><IMG SRC="images/spacer.gif" ALT="" WIDTH="13" HEIGHT="10"></TD></TR>
<TR VALIGN="TOP"><TD COLSPAN="3"><IMG SRC="images/body_bottom.gif" ALT="" width="100%" height="17"></TD></TR>

</TABLE>

</TD></TR>


<!--/body-->

<!--footer-->

<TR VALIGN="TOP"><TD>
<CENTER>
<TABLE CELLPADDING="0" CELLSPACING="0" BORDER="0" WIDTH="500">


<!--disclaimer-->
<TR><TD>
    <!--webbot bot="Include" U-Include="quickselect.html" TAG="BODY" startspan -->
<!--quickselect-->
<CENTER>
<FORM><SELECT SIZE="1" ONCHANGE="nav(this);" NAME="quickmenu">
<OPTION SELECTED>More Products...</OPTION>
<OPTION>   -------------------   </OPTION>
<OPTION VALUE="bdseries.html">Black Diamond Series</OPTION>
<OPTION VALUE="quantum.html">Quantum Series</OPTION>
<OPTION VALUE="s-fit_series.html">S-Fit Collection</OPTION>
<OPTION VALUE="waferseries.html">Wafer Onwall Series</OPTION>
<option value="subwoofers.html">SUBcompact Subwoofer Series</option>
<option value="subwoofers.html#VPSub">Value Powered Subwoofer Series</option>
<option value="inwall_ceiling.html">CM/PM In-Wall/In-Ceiling Series</option>
<OPTION VALUE="inwall_ceiling.html">Kevlar In-Wall/In-Ceiling Series</OPTION>
<OPTION VALUE="inwall_ceiling.html">Wafer In-Wall/In-Ceiling Series</OPTION>
<OPTION VALUE="outdoor.html">Atlantis Series</OPTION> 
<OPTION>   -------------------   </OPTION>
<OPTION VALUE="mainchannel.html">Main Channel </OPTION>
<OPTION VALUE="centerchannel.html">Center Channel</OPTION>
<OPTION VALUE="soundbars.html">Speaker Bars</OPTION>
<OPTION VALUE="surrounds.html">Surrounds</OPTION>
<OPTION VALUE="subwoofers.html">Powered Subwoofers </OPTION>
<OPTION VALUE="systems.html">Systems</OPTION>
<OPTION VALUE="inwall_ceiling.html">In-Wall &amp; Ceiling Speakers</OPTION>
<OPTION VALUE="outdoor.html">Outdoor Speakers</OPTION>
<OPTION VALUE="archived.html">Archived Designs</OPTION>
<OPTION>   -------------------   </OPTION>
<OPTION VALUE="index.html">Home</OPTION>
<OPTION VALUE="products.html">Products</OPTION>

<OPTION VALUE="buy.html">Where To Buy</OPTION>
<OPTION VALUE="reviews.html">Reviews</OPTION>
<OPTION VALUE="about.html">About Pinnacle</OPTION>
<OPTION VALUE="support.html">Support</OPTION>
</SELECT></FORM>
</CENTER>
<!--/quickselect-->

<!--webbot bot="Include" i-checksum="33909" endspan --><!--webbot bot="Include" U-Include="copyright.html" TAG="BODY" startspan -->

<p align="center"><FONT CLASS="Disclaimer"><B>© 1997-2016Pinnacle Speakers, All Rights Reserved </B><BR>COPYRIGHT NOTICE: Pinnacle<sup>&reg;</sup> Speakers owns the  copyrights to the content of this website which includes photographs, descriptive copy, tradenames, logos, layouts etc. Any unauthorized use of this material is an infringement of our copyrights and we will protect our copyrights to the fullest extent of the law.</FONT></p>

<!--webbot bot="Include" i-checksum="45377" endspan --></TD></TR><TR><TD><IMG SRC="images/spacer.gif" ALT="" WIDTH="1" HEIGHT="50" BORDER="0"></TD></TR>
<!--/disclaimer-->

</TABLE>
</CENTER>
<!--/footer-->

</TD></TR></TABLE>

</CENTER>
</BODY>
</HTML>

EOF;
}
}
?>