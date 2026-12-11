<?php 

namespace Pbo\Marketplace;

interface Paymentinterface {

    public function pay();

}

class payment implements paymentinterface {

public function pay() {
    return "metode pembayaran";
    }


}