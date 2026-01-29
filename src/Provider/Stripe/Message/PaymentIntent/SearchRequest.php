<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Message\PaymentIntent;

use Omnipay\Stripe\Message\PaymentIntents\AbstractRequest;

final class SearchRequest extends AbstractRequest
{
    /**
     * @return array<string>
     */
    public function getData(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    public function getQueryParams(): array
    {
        $data = [];
        $query = $this->getQuery();

        foreach ($query as $parameter => $queryValue) {
            if (!\is_array($queryValue)) {
                $data[] = \sprintf("%s: '%s'", $parameter, $queryValue);

                continue;
            }

            foreach ($queryValue as $name => $value) {
                $data[] = \sprintf("%s['%s']: '%s'", $parameter, $name, $value);
            }
        }

        return ['query' => \implode(' AND ', $data)];
    }

    public function getEndpoint(): string
    {
        return $this->endpoint . '/payment_intents/search?' . \http_build_query($this->getQueryParams());
    }

    /**
     * @param array<string, mixed> $value
     */
    public function setQuery(array $value): self
    {
        return $this->setParameter('query', $value);
    }

    /**
     * @return array<string, mixed>
     */
    public function getQuery(): array
    {
        return $this->getParameter('query');
    }

    public function getHttpMethod(): string
    {
        return 'GET';
    }
}
