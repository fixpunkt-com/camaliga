<?php
declare(strict_types=1);
namespace Quizpalme\Camaliga\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Content-ViewHelper
 * {namespace cam=Quizpalme\Camaliga\ViewHelpers}
 * <cam:content param="nicecontent"></cam:content>
 * A ViewHelper for the camaliga-content
 *
 * @package camaliga
 */
class ContentViewHelper extends AbstractViewHelper
{
	/**
	 * As this ViewHelper renders HTML, the output must not be escaped.
	 *
	 * @var bool
	 */
	protected $escapeOutput = false;
	
	/**
	 * @return void
	 */
	public function initializeArguments(): void
	{
	    parent::initializeArguments();
	    $this->registerArgument('param', 'string', 'String for rendering', true);
	}
	
	/**
	 * Content-ViewHelper
	 *
	 * @return string $result
	 */
	public function render(): string
	{
	    $uid = 0;
	    $request = $this->getRequest();
	    /** @var \TYPO3\CMS\Frontend\Page\PageInformation $pageInformation */
	    $pageInformation = $request->getAttribute('frontend.page.information');
	    $params = [];
	    $key = 'tx_camaliga_show';
	    $chash = '';
	    if (isset($_GET['tx_camaliga_show'])) {
	        $camaligaArray = $_GET['tx_camaliga_show'];
	        $chash = (isset($_GET['cHash'])) ? $_GET['cHash'] : '';
	    } else if (isset($_POST['tx_camaliga_show'])) {
	        $camaligaArray = $_POST['tx_camaliga_show'];
	        $chash = (isset($_POST['cHash'])) ? $_POST['cHash'] : '';
	    } else if (isset($_GET['tx_camaliga_showextended'])) {
	        $key = 'tx_camaliga_showextended';
	        $camaligaArray = $_GET['tx_camaliga_showextended'];
	        $chash = (isset($_GET['cHash'])) ? $_GET['cHash'] : '';
	    } else if (isset($_POST['tx_camaliga_showextended'])) {
	        $key = 'tx_camaliga_showextended';
	        $camaligaArray = $_POST['tx_camaliga_showextended'];
	        $chash = (isset($_POST['cHash'])) ? $_POST['cHash'] : '';
	    } else {
	    	$camaligaArray = [];
	    }
	   	if (isset($camaligaArray['content'])) {
	        $params['id'] = (string) $pageInformation->getId();
	        $params[$key . '[action]'] = $camaligaArray['action'];
	        $params[$key . '[controller]'] = $camaligaArray['controller'];
	        $params[$key . '[content]'] = $camaligaArray['content'];
	        $cacheHashCalculator = GeneralUtility::makeInstance(\TYPO3\CMS\Frontend\Page\CacheHashCalculator::class);
	        $calculated = $cacheHashCalculator->calculateCacheHash($params);
	        if ($chash == $calculated) {
	            $uid = intval($camaligaArray['content']);
	        }
	    } else {
	        /** @var \Psr\Http\Message\ServerRequestInterface $request */
	        $pageArguments = $request->getAttribute('routing');
	        $arguments = $pageArguments->getRouteArguments();
	        if (isset($arguments['tx_camaliga_show']) && isset($arguments['tx_camaliga_show']['content'])) {
	            $uid = intval($arguments['tx_camaliga_show']['content']);
	        } else if (isset($arguments['tx_camaliga_showextended']) && isset($arguments['tx_camaliga_showextended']['content'])) {
	            $uid = intval($arguments['tx_camaliga_showextended']['content']);
	        }
	    }
	    //$lang = intval($_GET['L']);
        $contentRepository = GeneralUtility::makeInstance(\Quizpalme\Camaliga\Domain\Repository\ContentRepository::class);
        $row = [];
        $row['camaliga_title'] = '???';
        $row['camaliga_shortdesc'] = '';
        $row['camaliga_link'] = '';
        $row['camaliga_image'] = '';
        $row['camaliga_street'] = '';
        $row['camaliga_zip'] = '';
        $row['camaliga_city'] = '';
        $row['camaliga_country'] = '';
        $row['camaliga_person'] = '';
        $row['camaliga_phone'] = '';
        $row['camaliga_mobile'] = '';
        $row['camaliga_email'] = '';
        $row['camaliga_latitude'] = '';
        $row['camaliga_longitude'] = '';
        $row['camaliga_custom1'] = '';
        $row['camaliga_custom2'] = '';
        $row['camaliga_custom3'] = '';
        if ($uid > 0) {
            $entry = $contentRepository->findOneByUid2($uid);
            if ($entry && $entry->getUid()) {
            	$row['camaliga_title'] = $entry->getTitle();
                $row['camaliga_shortdesc'] = $entry->getShortdesc();
                $row['camaliga_link'] = $entry->getLink();
                $row['camaliga_image'] = $entry->getFalimage();
                $row['camaliga_street'] = $entry->getStreet();
                $row['camaliga_zip'] = $entry->getZip();
                $row['camaliga_city'] = $entry->getCity();
                $row['camaliga_country'] = $entry->getCountry();
                $row['camaliga_person'] = $entry->getPerson();
                $row['camaliga_phone'] = $entry->getPhone();
                $row['camaliga_mobile'] = $entry->getMobile();
                $row['camaliga_email'] = $entry->getEmail();
                $row['camaliga_latitude'] = $entry->getLatitude();
                $row['camaliga_longitude'] = $entry->getLongitude();
                $row['camaliga_custom1'] = $entry->getCustom1();
                $row['camaliga_custom2'] = $entry->getCustom2();
                $row['camaliga_custom3'] = $entry->getCustom3();
			}
		}
		return str_replace(
			array_keys($row),
			array_values($row),
		    (string) $this->arguments['param']
		);
	}
	
	
	private function getRequest(): ServerRequestInterface|null
	{
	    if ($this->renderingContext->hasAttribute(ServerRequestInterface::class)) {
	        return $this->renderingContext->getAttribute(ServerRequestInterface::class);
	    }
	    return null;
	}
}