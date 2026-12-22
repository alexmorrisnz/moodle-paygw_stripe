<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace paygw_stripe\hook;

/**
 * Hook dispatched when the gateway needs a label for a purchase, e.g. the product name in Stripe Checkout.
 *
 * Moodle's payment service provider interface has no callback for a description, so the gateway only
 * knows enrol_fee. The component that owns the payable can answer this hook with a plain-text label.
 * The label is resolved on the server from the purchase identifiers; nothing from the browser is used.
 *
 * @package    paygw_stripe
 * @copyright  2026 Wunderbyte GmbH
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\core\attribute\label('Allows the component that owns a payable to name the purchase for Stripe.')]
#[\core\attribute\tags('payment')]
final class purchase_description {
    /** @var string|null Label given by a callback, null while nobody answered. */
    private ?string $description = null;

    /**
     * Constructor.
     *
     * @param string $component Component of the payable.
     * @param string $paymentarea Payment area of the payable.
     * @param int $itemid Item id of the payable.
     */
    public function __construct(
        /** @var string Component of the payable. */
        public readonly string $component,
        /** @var string Payment area of the payable. */
        public readonly string $paymentarea,
        /** @var int Item id of the payable. */
        public readonly int $itemid
    ) {
    }

    /**
     * Returns the label a callback has set, or null.
     *
     * @return string|null
     */
    public function get_description(): ?string {
        return $this->description;
    }

    /**
     * Sets the label of the purchase. Tags are removed, entities decoded and white space trimmed; an empty label is ignored.
     *
     * @param string $description Plain-text label.
     */
    public function set_description(string $description): void {
        $description = trim(html_entity_decode(strip_tags($description), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($description !== '') {
            $this->description = $description;
        }
    }
}
