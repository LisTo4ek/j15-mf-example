<?php

declare(strict_types=1);

namespace App\Provider\Amex\Service;

use App\Provider\Amex\Response\Resource\Redirect;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

readonly class AmexNextStepExtractorService
{
    public function __construct(
        private Environment $twig,
    ) {
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function extractNextStep(Redirect $redirect): ?string
    {
        if (
            empty($redirect->getCustomizedHtml()?->getThreeDs2()?->getAcsUrl())
            && empty($redirect->getCustomizedHtml()?->getThreeDs2()->getMethodUrl())
        ) {
            return $redirect->getHtml();
        }

        $content = [];

        $content['action'] = $redirect->getCustomizedHtml()->getThreeDs2()->getAcsUrl()
            ?? $redirect->getCustomizedHtml()->getThreeDs2()->getMethodUrl();

        if ($redirect->getCustomizedHtml()->getThreeDs2()->getMethodPostData()) {
            $content['inputName'] = 'threeDSMethodData';
            $content['inputValue'] = $redirect->getCustomizedHtml()->getThreeDs2()->getMethodPostData();
        }

        if ($redirect->getCustomizedHtml()->getThreeDs2()->getCReq()) {
            $content['inputName'] = 'creq';
            $content['inputValue'] = $redirect->getCustomizedHtml()->getThreeDs2()->getCReq();
        }

        return $this->twig->render('amex/amexRedirectPage.html.twig', $content);
    }
}
