<?php

namespace Hyva\TaggrsDataLayer\Plugin;

use Magento\Checkout\Controller\Sidebar\RemoveItem;
use Taggrs\DataLayer\Plugin\AbstractRemoveFromCart;

/**
 * remove_from_cart for the Hyvä minicart.
 */
class SidebarRemoveFromCart extends AbstractRemoveFromCart
{
    public function beforeExecute(RemoveItem $subject)
    {
        $this->storeRemovedItem($subject->getRequest()->getParam('item_id'));
    }
}
