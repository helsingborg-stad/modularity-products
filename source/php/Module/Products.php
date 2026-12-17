<?php

declare(strict_types=1);

namespace ModularityProducts\Module;

/**
 * Class Products
 * @package Products\Module
 */
class Products extends \Modularity\Module
{
    public $slug = 'products';
    public $supports = [];

    public function init()
    {
        $this->nameSingular = __('Products', 'modularity-products');
        $this->namePlural = __('Products', 'modularity-products');
        $this->description = __('An addon for displaying products.', 'modularity-products');
    }

    /**
     * Data array
     * @return array $data
     */
    public function data(): array
    {
        $data = [];

        //Append field config
        $data = array_merge($data, (array) \Modularity\Helper\FormatObject::camelCase(
            $this->getFields(),
        ));

        $data['products'] = is_array($data['products'] ?? null) ? $data['products'] : [];
        foreach ($data['products'] as &$product) {
            if (!empty($product['bulletPoints'])) {
                foreach ($product['bulletPoints'] as &$bulletPoint) {
                    $bulletPoint['icon']['src'] = 'check_circle';
                    $bulletPoint['size'] = 'sm';
                }
            }

            if (!empty($product['prices'])) {
                foreach ($product['prices'] as &$price) {
                    if (empty($price['amount']) || $price['amount'] == 0) {
                        $price = $this->getFreePrice($price);
                    } else {
                        $price['frequency'] = $this->showAsToFrequency($price['showAs']);
                    }
                }
            }

            if (!empty($product['image'])) {
                $product['image']['url'] = wp_get_attachment_image_url($product['image']['id'], [128, 128]);
            }
        }

        $data['lang'] = (object) [
            'configurationTitle' => $this->nameSingular,
            'configurationMessage' => __('Add a product to display this module.', 'modularity-products'),
        ];
        $data['hasContent'] = !empty($data['products']);

        $data['columnWidth'] = $data['hasContent'] ? 12 / count($data['products']) : 0;

        return $data;
    }

    /**
     * Blade Template
     * @return string
     */
    public function template(): string
    {
        return 'products.blade.php';
    }

    private function getFreePrice($price)
    {
        if ($price['noCostText']) {
            $price['amount'] = $price['noCostText'];
        } else {
            $price['amount'] = __('Free', 'modularity-products');
        }
        $price['currency'] = false;
        $price['frequency'] = false;

        return $price;
    }

    private function showAsToFrequency($showAs)
    {
        switch ($showAs) {
            case 'mon':
                return __('mon', 'modularity-products');
            case 'yr':
                return __('yr', 'modularity-products');
            case 'pc':
                return __('pc', 'modularity-products');
            case 'person':
                return __('person', 'modularity-products');
        }
    }

    /**
     * Available "magic" methods for modules:
     * init()            What to do on initialization
     * data()            Use to send data to view (return array)
     * style()           Enqueue style only when module is used on page
     * script            Enqueue script only when module is used on page
     * adminEnqueue()    Enqueue scripts for the module edit/add page in admin
     * template()        Return the view template (blade) the module should use when displayed
     */
}
