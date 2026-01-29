<?php

declare(strict_types=1);

namespace App\Tests\Application\Api\Controller\ApiCheckoutController;

use App\Api\Mapping\ApiMoneyMapper;
use App\Entity\Checkout;
use App\Entity\CheckoutItem;
use App\Entity\CheckoutTripSegment;
use App\Tests\Application\FixtureAwareTestCase;

abstract class ApiCheckoutTestCase extends FixtureAwareTestCase
{
    /**
     * @param array<string, mixed> $inputParams
     */
    protected function validateTrip(array $inputParams, ?Checkout $original, Checkout $checkout): void
    {
        $trip = $checkout->getTrip();
        if (isset($inputParams['trip'])) {
            self::assertSameSize($inputParams['trip']['segments'], $trip->getSegments());
            foreach ($inputParams['trip']['segments'] as $inputSegment) {
                /** @var CheckoutTripSegment $segment */
                $segment = $trip->getSegments()->current();
                self::assertEquals($inputSegment['departure_at'], $segment->getDepartureAt()->format(DATE_ATOM));
                self::assertEquals($inputSegment['origin'], $segment->getOrigin());
                self::assertEquals($inputSegment['destination'], $segment->getDestination());
                $trip->getSegments()->next();
            }
        } elseif ($original) {
            self::assertSameSize($original->getTrip()->getSegments(), $trip->getSegments());
            /** @var CheckoutTripSegment $originalSegment */
            foreach ($original->getTrip()->getSegments() as $originalSegment) {
                /** @var CheckoutTripSegment $segment */
                $segment = $trip->getSegments()->current();
                self::assertEquals(
                    $originalSegment->getDepartureAt()->getTimestamp(),
                    $segment->getDepartureAt()->getTimestamp()
                );
                self::assertEquals($originalSegment->getOrigin(), $segment->getOrigin());
                self::assertEquals($originalSegment->getDestination(), $segment->getDestination());
                $trip->getSegments()->next();
            }
        }
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    protected function validateBillingContact(array $inputParams, ?Checkout $original, Checkout $checkout): void
    {
        $contact = $checkout->getContact();
        if (isset($inputParams['billing_contact'])) {
            self::assertEquals($inputParams['billing_contact']['name'], $contact->getName());
            self::assertEquals($inputParams['billing_contact']['phone'], $contact->getPhone());
            self::assertEquals($inputParams['billing_contact']['email'], $contact->getEmail());
        } elseif ($original) {
            self::assertEquals($original->getContact()->getName(), $contact->getName());
            self::assertEquals($original->getContact()->getPhone(), $contact->getPhone());
            self::assertEquals($original->getContact()->getEmail(), $contact->getEmail());
        }
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    protected function validateBillingAddress(array $inputParams, ?Checkout $original, Checkout $checkout): void
    {
        $address = $checkout->getAddress();
        if (isset($inputParams['billing_address'])) {
            self::assertEquals($inputParams['billing_address']['line1'], $address->getLine1());
            self::assertEquals($inputParams['billing_address']['line2'], $address->getLine2());
            self::assertEquals($inputParams['billing_address']['city'], $address->getCity());
            self::assertEquals($inputParams['billing_address']['state'], $address->getState());
            self::assertEquals($inputParams['billing_address']['country'], $address->getCountry());
            self::assertEquals($inputParams['billing_address']['zip'], $address->getZip());
        } elseif ($original) {
            self::assertEquals($original->getAddress()->getLine1(), $address->getLine1());
            self::assertEquals($original->getAddress()->getLine2(), $address->getLine2());
            self::assertEquals($original->getAddress()->getCity(), $address->getCity());
            self::assertEquals($original->getAddress()->getState(), $address->getState());
            self::assertEquals($original->getAddress()->getCountry(), $address->getCountry());
            self::assertEquals($original->getAddress()->getZip(), $address->getZip());
        }
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    protected function validateItems(array $inputParams, ?Checkout $original, Checkout $checkout): void
    {
        $items = $checkout->getItems();
        if (isset($inputParams['items'])) {
            self::assertSameSize($inputParams['items'], $items);
            foreach ($inputParams['items'] as $inputItem) {
                /** @var CheckoutItem $item */
                $item = $items->current();
                self::assertEquals($inputItem['amount'], ApiMoneyMapper::toApiMoney($item->getAmount()));
                self::assertEquals($inputItem['type'], $item->getType()->value);
                self::assertEquals($inputItem['description'], $item->getDescription());
                $items->next();
            }
        } elseif ($original) {
            /** @var CheckoutItem $originalItem */
            foreach ($original->getItems() as $originalItem) {
                /** @var CheckoutItem $item */
                $item = $items->current();
                self::assertEquals($originalItem->getAmount(), ApiMoneyMapper::toApiMoney($item->getAmount()));
                self::assertEquals($originalItem->getType()->value, $item->getType()->value);
                self::assertEquals($originalItem->getDescription(), $item->getDescription());
                $items->next();
            }
        }
    }

    /**
     * @param array<string, mixed> $inputParams
     */
    protected function validateCheckoutAmount(array $inputParams, ?Checkout $original, Checkout $checkout): void
    {
        if (!empty($inputParams['items'])) {
            $itemsAmount = .0;
            foreach ($inputParams['items'] as $item) {
                $itemsAmount += $item['amount'];
            }

            $amount = (int) $itemsAmount;
        } elseif ($original) {
            $amount = ApiMoneyMapper::toApiMoney($original->getAmount());
        } elseif (isset($inputParams['amount'])) {
            $amount = (int) $inputParams['amount'];
        } else {
            $amount = ApiMoneyMapper::toApiMoney($checkout->getAmount());
        }

        self::assertEquals($amount, ApiMoneyMapper::toApiMoney($checkout->getAmount()));
    }
}
