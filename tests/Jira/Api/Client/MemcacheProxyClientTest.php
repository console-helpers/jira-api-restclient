<?php

namespace Tests\chobie\Jira\Api\Client;


use chobie\Jira\Api;
use chobie\Jira\Api\Authentication\Anonymous;
use chobie\Jira\Api\Client\ClientInterface;
use Tests\chobie\Jira\AbstractTestCase;
use Tests\chobie\Jira\Api\Client\Fixture\InMemoryCacheProxyClient;

class MemcacheProxyClientTest extends AbstractTestCase
{

	public function testOnlyGetRequestsAreCachedAndQueryParametersDistinguishEntries()
	{
		$url = '/rest/api/2/search/jql';
		$endpoint = 'https://jira.example.com';
		$credential = new Anonymous();
		$first_query = array('jql' => 'project = FIRST');
		$second_query = array('jql' => 'project = SECOND');
		$first_response = '{"issues":[{"key":"FIRST-1"}]}';
		$second_response = '{"issues":[{"key":"SECOND-1"}]}';
		$post_response = '{"issues":[]}';

		$client = $this->prophesize(ClientInterface::class);
		$client->sendRequest(Api::REQUEST_GET, $url, $first_query, $endpoint, $credential)
			->willReturn($first_response)
			->shouldBeCalledTimes(1);
		$client->sendRequest(Api::REQUEST_GET, $url, $second_query, $endpoint, $credential)
			->willReturn($second_response)
			->shouldBeCalledTimes(1);
		$client->sendRequest(Api::REQUEST_POST, $url, $first_query, $endpoint, $credential)
			->willReturn($post_response)
			->shouldBeCalledTimes(2);
		$proxy = new InMemoryCacheProxyClient($client->reveal());

		$requests = array(
			array(Api::REQUEST_GET, $first_query, $first_response),
			array(Api::REQUEST_GET, $second_query, $second_response),
			array(Api::REQUEST_POST, $first_query, $post_response),
			array(Api::REQUEST_POST, $first_query, $post_response),
			array(Api::REQUEST_GET, $first_query, $first_response),
			array(Api::REQUEST_GET, $second_query, $second_response),
		);

		foreach ( $requests as list ($method, $query, $expected_response) ) {
			$this->assertSame($expected_response, $proxy->sendRequest($method, $url, $query, $endpoint, $credential));
		}
	}

}
