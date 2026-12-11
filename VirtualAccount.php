<?php 
namespace Pbo\Marketplace;

require_once('./payment.php');

use Pbo\Marketplace\payment; 

class VirtualAccount extends payment {

    public function pay() {
        return "bayar via va";
    }
}