<?php
session_start();
include('Authentication.php');
$query = $_REQUEST['encResponse'];

$authKey = 'PM9q64nAK1ocE5kR';
$authIV = 'jsRxsJezXl6ZrXfr';

$decText = null;
$AesCipher = new AesCipher();
$decText = $AesCipher -> decrypt($authKey, $authIV, $query); 
echo $decText;

$token = strtok($decText,"&");
//echo $token;
$i=0;

/* response value After Decryption

payerName=YUVRAJ MISHRA&payerEmail=yuvraj.mishra@sabpaisa.in&payerMobile=7004069540&clientTxnId=1907&payerAddress=NA&amount=10.0
&clientCode=NITE5&paidAmount=10.1&paymentMode=Debit Card&bankName=BOB&amountType=INR&status=FAILED&statusCode=0300&challanNumber=null
&sabpaisaTxnId=883602112220421050&sabpaisaMessage=Sorry, Your Transaction has Failed.&bankMessage=DebitCard&bankErrorCode=null
&sabpaisaErrorCode=null&bankTxnId=101202235510088892&transDate=Wed Dec 21 16:26:28 IST 2022&udf1=NA&udf2=NA&udf3=NA&udf4=NA&udf5=NA
&udf6=NA&udf7=NA&udf8=NA&udf9=null&udf10=null&udf11=null&udf12=null&udf13=null&udf14=null&udf15=null&udf16=null&udf17=null&udf18=null
&udf19=null&udf20=nulli- */

//echo $token;

while ($token !== false)
{
  $i=$i+1;
  $token1=strchr($token, "=");
  $token=strtok("&");
  $fstr=ltrim($token1,"=");

 //echo "i-". $i . '='. $fstr;
 //echo '<br>';

 //echo $fstr;
 if($i==1)
      $payerName=$fstr;
  if($i==2)
      $payerEmail=$fstr;
  if($i==3)
      $payerMobile=$fstr;
  if($i==4)
      $clientTxnId=$fstr;
  if($i==5)
      $payerAddress=$fstr;
  if($i==6)
      $amount=$fstr;
  if($i==7)
      $clientCode=$fstr;
  if($i==8)
      $paidAmount=$fstr;
  if($i==9)
      $paymentMode=$fstr;
  if($i==10)
      $bankName=$fstr;
  if($i==11)
      $amountType=$fstr;
  if($i==12)
      $status=$fstr;  
  if($i==13)
	    $statusCode=$fstr; 
  if($i==14)
	    $challanNumber=$fstr;
  if($i==15)
	    $sabpaisaTxnId=$fstr;
  if($i==16)
	    $sabpaisaMessage=$fstr;
  if($i==17)
	    $bankMessage=$fstr;
  if($i==18)
	    $bankErrorCode=$fstr;
  if($i==19)
	    $sabpaisaErrorCode=$fstr;
  if($i==20)
	    $bankTxnId=$fstr;				
  if($i==21)
      $transDate=$fstr;
  if($i==22)
      $udf1=$fstr;

	if($token == true)
	{
	   // $up = "UPDATE  buy_now SET txid='$pgTxnId', tx_dt='$transDate', status='1' WHERE student_id='$userid'";
	      //$up = "UPDATE  buy_now SET txid='$pgTxnId', tx_dt='$transDate', status=1 WHERE student_id=$ufd20";
	     // echo $up;
	  //  mysqli_query($conn,$up);
	    
	}

}
?>

<?php
//include('header.php');
?>

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Payment Success Page</div>
                </div>
               
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent2">
                        <div class="row">
                          <h1>Thank You, Your payment for Rs. <?php echo $amount;?> is <?= $status; ?>. You can have your reciept by clicking on print button given below. </h1>
                            <div class="col-md-6 col-sm-6">
                                
                                 <ul>
            <li>Payer ID: <?php echo $udf1; ?></li>
            <li>Payer Name: <?php echo $payerName; ?></li>
            <li>Payer Email: <?php echo $payerEmail; ?></li>
            <li>Payer Mobile: <?php echo $payerMobile; ?></li>
            <li>Client Transaction ID: <?php echo $clientTxnId; ?></li>
            <li>Payer Address: <?php echo $payerAddress; ?></li>
            <li>Amount: <?php echo $amount; ?></li>
            <li>Client Code: <?php echo $clientCode; ?></li>
            <li>Paid Amount: <?php echo $paidAmount; ?></li>
            <li>Payment Mode: <?php echo $paymentMode; ?></li>
            <li>Bank Name: <?php echo $bankName; ?></li>
            <li>Amount Type: <?php echo $amountType; ?></li>
            <li>Status: <?php echo $status; ?></li>
            <li>Status Code: <?php echo $statusCode; ?></li>
            <li>Challan Number: <?php echo $challanNumber; ?></li>
            <li>SabPaisa Transaction ID: <?php echo $sabpaisaTxnId; ?></li>
            <li>SabPaisa Message: <?php echo $sabpaisaMessage; ?></li>
            <li>Bank Message: <?php echo $bankMessage; ?></li>
            <li>Bank Error Code: <?php echo $bankErrorCode; ?></li>
            <li>SabPaisa Error Code: <?php echo $sabpaisaErrorCode; ?></li>
            <li>Bank Transaction ID: <?php echo $bankTxnId; ?></li>
            <li>Transaction Date: <?php echo $transDate; ?></li>
        </ul>
                                
                                    <a href="pdf/fpdf/add_receipt.php?user_id=<?php echo $userid?>&pay_type=Pros_Fee" class="btn btn-success" target="_blank">Print Receipt</a>
                                    <a href="download_prospectus.php?user_id=<?php echo $userid?>" class="btn btn-primary">Download Prospectus</a>
                                    <br>
                                     <br>
                                    <p> <span class="badge badge-sucess">Note:</span> You can print recipt any time if required.</p>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    // include('footer.php');
     ?>