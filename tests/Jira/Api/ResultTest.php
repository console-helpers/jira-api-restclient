<?php

namespace Tests\chobie\Jira\Api;


use chobie\Jira\Api\Result;
use chobie\Jira\Issue;
use Tests\chobie\Jira\AbstractTestCase;

class ResultTest extends AbstractTestCase
{

	public function testGetIssuesPreservesPageOrder()
	{
		$payload = array(
			'total' => 5,
			'issues' => array(
				array('key' => 'TEST-2', 'fields' => array('summary' => 'Second issue')),
				array('key' => 'TEST-1', 'fields' => array('summary' => 'First issue')),
			),
		);
		$result = new Result($payload);

		$this->assertSame(5, $result->getTotal());
		$this->assertSame(2, $result->getIssuesCount());
		$this->assertSame($payload, $result->getResult());

		$issues = $result->getIssues();
		$this->assertCount(2, $issues);
		$this->assertContainsOnlyInstancesOf(Issue::class, $issues);
		$this->assertSame('TEST-2', $issues[0]->getKey());
		$this->assertSame('Second issue', $issues[0]->getSummary());
		$this->assertSame('TEST-1', $issues[1]->getKey());
	}

	public function testGetIssuesWhenResponseHasNoIssuesField()
	{
		$result = new Result(array('nextPageToken' => 'next-page'));

		$this->assertSame(0, $result->getIssuesCount());
		$this->assertSame(array(), $result->getIssues());
	}

}
