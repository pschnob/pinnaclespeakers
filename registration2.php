<?php
$name = $_REQUEST['name'] ;
$email = $_REQUEST['email'] ;
$address = $_REQUEST['address'] ;
$city = $_REQUEST['city'] ;
$state = $_REQUEST['state'] ;
$zip = $_REQUEST['zip'] ;
$model = $_REQUEST['model'] ;
$month = $_REQUEST['month'] ;
$year = $_REQUEST['year'] ;
$dealer = $_REQUEST['dealer'] ;
$dealercity = $_REQUEST['dealercity'] ;
$dealerstate = $_REQUEST['dealerstate'] ;
$comments = $_REQUEST['comments'] ;

if (preg_match("/cc:/", $name) || 
	preg_match("/CC:/", $name) || 
	preg_match("/\\\\n/", $name) ||
	preg_match("/\\\\r/", $name) ||  
	preg_match("/\\\\n/", $email) || 
	preg_match("/\\\\r/", $email) || 
	preg_match("/cc:/", $email) || 
	preg_match("/CC:/", $email) || 
	preg_match("/\\\\r/", $address) || 
	preg_match("/\\\\n/", $address) ||
	preg_match("/cc:/", $address) ||
	preg_match("/CC:/", $address) ||
	preg_match("/http/", $address) ||
	preg_match("/http/", $name) ||
	preg_match("/http/", $email) ||
	preg_match("/http/", $city) ||
	preg_match("/http/", $model) ||
	preg_match("/http/", $dealer) ||
	preg_match("/http/", $dealercity) ||
	preg_match("/http/", $comments) ||
	preg_match("/:\/\//", $address) ||
	preg_match("/www/", $name) ||
	preg_match("/www/", $address) || 
	preg_match("/www/", $email) ||
	preg_match("/www/", $city) ||
	preg_match("/www/", $model) ||
	preg_match("/www/", $dealer) ||
	preg_match("/www/", $dealercity) ||
	preg_match("/www/", $comments) ||
	preg_match("/.com/", $address) || 
	preg_match("/.net/", $address) || 
	preg_match("/.org/", $address) || 
	preg_match("/.info/", $address) || 
	preg_match("/.biz/", $address) ||
	preg_match("/.eu/", $address)) {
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
<TITLE>Product Registration</TITLE>
  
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
                     <font class="copy"><h1>Product Registration:</h1></font>
					 <font class="copy">Please avoid using backslash (\) and colon (:) characters.</font><br><br>

EOF;
echo <<<EOF
					 <font face="verdana" color="#FF0000">*The CAPTCHA text was entered incorrectly. Please retry.</font><br>
				     <FORM action="registration2.php" method="POST">
					   <p>
					   <table>
					    <tr>
						 <td>
						<LABEL for="name"><font class="copy" size="3">Name: </font></LABEL></td><td>
						<INPUT type="text" name="name" value="$name" maxlength="50"><BR></td></tr><tr><td>
						<LABEL for="email"><font class="copy" size="3">Email Address: </font></LABEL></td><td>
						<INPUT type="text" name="email" value="$email" maxlength="50"><BR></td></tr><tr><td>
						<LABEL for="address"><font class="copy" size="3">Shipping Address: </font></LABEL></td><td>
						<INPUT type="text" name="address" value="$address" maxlength="50"><BR></td></tr><tr><td>
						<LABEL for="city"><font class="copy" size="3">City: </font></LABEL></td><td>
						<INPUT type="text" name="city" value="$city" maxlength="50"><BR></td></tr><tr><td>
						<LABEL for="State"><font class="copy" size="3">US State/CA Province: </font></LABEL></td><td>
						<SELECT name="state">
						<option value="$state">$state</option> 
</select><BR></td></tr><tr><td>
						<LABEL for="zip"><font class="copy" size="3">Zip Code: </font></LABEL></td><td>
						<INPUT type="text" name="zip" value="$zip" maxlength="10"><BR></td></tr><tr><td>
						<LABEL for="model"><font class="copy" size="3">Model(s): </font></LABEL></td><td>
						<INPUT type="text" name="model" value="$model" maxlength="50"><BR></td></tr><tr><td>
						<font class="copy" size="3">Purchase Date: </font></td><td>
							<select name="month">
							<option label="$month" value="$month">$month</option>
						</select>
						<select name="year">
						<option label="$year" value="$year">$year</option>
						</select><BR>
						</td></tr>
						<tr><td>
						<LABEL for="dealer"><font class="copy" size="3">Dealer Name: </font></LABEL></td><td>
						<INPUT type="text" name="dealer" value="$dealer" maxlength="50"><BR></td></tr><tr><td>
						<LABEL for="dealercity"><font class="copy" size="3">Dealer City: </font></LABEL></td><td>
						<INPUT type="text" name="dealercity" value="$dealercity" maxlength="50"><BR></td></tr><tr><td>
						<LABEL for="dealerstate"><font class="copy" size="3">Dealer State: </font></LABEL></td><td>
						<SELECT name="dealerstate">
						<option value="$dealerstate">$dealerstate</option>
					</select>
					<BR></td></tr>
					<tr><td>
						<label for="comments"><font class="copy" size="3">Comments: </font></LABEL></td>
						<td>
						<textarea name="comments" cols="50" rows="5" maxlength="300" onkeyup="return maxlength(this)">$comments</textarea>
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
<OPTION VALUE="bdseries.html">Black Diamond Series</OPTION>
<OPTION VALUE="quantum.html">Quantum Series</OPTION>
<OPTION VALUE="s-fit_series.html">Sonic Fit Collection</OPTION>
<option value="subwoofers.html">SUBcompact Subwoofer Series</option>
<option value="subwoofers.html#VPSub">Value Powered Subwoofer Series</option>
<option value="inwall_ceiling.html">CM/PM In-Wall/In-Ceiling Series</option>
<OPTION VALUE="inwall_ceiling.html">Kevlar In-Wall/In-Ceiling Series</OPTION>
<OPTION VALUE="outdoor.html">Atlantis Series</OPTION> 
<OPTION>   -------------------   </OPTION>
<OPTION VALUE="mainchannel.html">Main Channel </OPTION>
<OPTION VALUE="centerchannel.html">Center Channel</OPTION>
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

<!--webbot bot="Include" i-checksum="11044" endspan -->
</FORM>
</CENTER></TD></TR>
<!--/quickselect-->

<!--disclaimer-->
<TR><TD><CENTER>
	<!--webbot bot="Include" U-Include="copyright.html" TAG="BODY" startspan -->

<p align="center"><FONT CLASS="Disclaimer"><B>© 1997-2016Copyright Pinnacle Speakers, All Rights Reserved</B><BR>COPYRIGHT NOTICE: Pinnacle<sup>&reg;</sup> Speakers owns the  copyrights to the content of this website which includes photographs, descriptive copy, tradenames, logos, layouts etc. Any unauthorized use of this material is an infringement of our copyrights and we will protect our copyrights to the fullest extent of the law.</FONT></p>

<!--webbot bot="Include" i-checksum="45375" endspan --></CENTER></TD></TR><TR><TD><IMG SRC="images/spacer.gif" ALT="" WIDTH="1" HEIGHT="50" BORDER="0"></TD></TR>
<!--/disclaimer-->

</TABLE>
</CENTER>
<!--/footer-->

</TD></TR></TABLE>

</CENTER>
</BODY>
</HTML>

EOF;
	
   
  } else {

$to = "pinnacle@pinnaclespeakers.com";
$subject = "Product Registration";
$body = "Pinnacle Product Registration Form:\n\n Name: $name \nEmail: $email \nAddress: $address \nCity: $city\nState: $state\nZip: $zip\nModel: $model\nPurchase Month: $month\nPurchase Year:$year \nDealer: $dealer\nDealer City: $dealercity\nDealer State: $dealerstate\nComments:  $comments";
$body = wordwrap($body, 70);
mail($to, $subject, $body); 

echo <<<EOF
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<HTML>
<HEAD>
<meta http-equiv="Content-Language" content="en-us">
<TITLE>Thank You For Registering Your Product</TITLE>
  <link rel="shortcut icon" href="/images/wcspkrvsm.ico" />
<META NAME="description" CONTENT="Pinnacle Speakers">
<META NAME="keywords" CONTENT="Pinnacle Speakers">
<META HTTP-EQUIV="EXPIRES" CONTENT="0">
<META HTTP-EQUIV="PRAGMA" CONTENT="no-cache">
<META NAME="author" CONTENT="Back Nine Graphics">
<meta http-equiv="refresh" content="6;url=http://www.pinnaclespeakers.com/products.html">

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
<p align="center"><b><u><font class="copy">Registration is now complete.&nbsp;&nbsp; Thank you for registering your Pinnacle product!</font></b></u></p>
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

<p align="center"><FONT CLASS="Disclaimer"><B>© 1997-2016Copyright Pinnacle Speakers, All Rights Reserved </B><BR>COPYRIGHT NOTICE: Pinnacle<sup>&reg;</sup> Speakers owns the  copyrights to the content of this website which includes photographs, descriptive copy, tradenames, logos, layouts etc. Any unauthorized use of this material is an infringement of our copyrights and we will protect our copyrights to the fullest extent of the law.</FONT></p>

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