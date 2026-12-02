<?php

namespace Tests\chobie\Jira\Api\Authentication;


use chobie\Jira\Api\Authentication\Anonymous;
use Tests\chobie\Jira\AbstractTestCase;

class AnonymousTest extends AbstractTestCase
{

	public function testAnonymousAuthenticationProvidesNoCredentials()
	{
		$authentication = new Anonymous();

		$this->assertNull($authentication->getId());
		$this->assertNull($authentication->getPassword());
		$this->assertNull($authentication->getCredential());
	}

}
