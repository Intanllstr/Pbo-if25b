<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php"');
require_once('./payment.php"');

Use Pbo\Marketplace\Produk;
Use Pbo\Marketplace\payment;

class Jasa {

    use Produk;

    public function payment(payment $payment) {
        return $payment->pay();

    }

}