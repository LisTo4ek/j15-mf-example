<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Stripe\Builder;

use App\Provider\Stripe\Builder\StripeEventBuilder;
use Hamcrest\Core\IsEqual;
use Psr\Http\Message\RequestInterface;
use Stripe\Event;
use Stripe\PaymentIntent;
use Stripe\StripeObject;

class MockStripeEventBuilder extends StripeEventBuilder
{
    public function build(RequestInterface $request): Event
    {
        $event = new Event();

        /** @var StripeObject|\Mockery\MockInterface $data */
        $data = \Mockery::spy(StripeObject::class);

        /** @var StripeObject|\Mockery\MockInterface $object */
        $object = \Mockery::spy(StripeObject::class);

        /** @var \Mockery\Expectation $offsetGet */
        $offsetGet = $object->shouldReceive('offsetGet');
        $offsetGet->with(IsEqual::equalTo('type'))
            ->andReturn(PaymentIntent::OBJECT_NAME);

        /** @var \Mockery\Expectation $offsetGet1 */
        $offsetGet1 = $object->shouldReceive('offsetGet');
        $offsetGet1->with(IsEqual::equalTo('id'))
            ->andReturn('some_id');

        /** @var \Mockery\Expectation $offsetGet2 */
        $offsetGet2 = $data->shouldReceive('offsetGet');
        $offsetGet2->with(IsEqual::equalTo('object'))
            ->andReturn($object);

        $event->data = $data;

        return $event;
    }
}
