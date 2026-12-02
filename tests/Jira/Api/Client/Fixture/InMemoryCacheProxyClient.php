<?php

namespace Tests\chobie\Jira\Api\Client\Fixture;


use chobie\Jira\Api\Client\ClientInterface;
use chobie\Jira\Api\Client\MemcacheProxyClient;

final class InMemoryCacheProxyClient extends MemcacheProxyClient
{

	/**
	 * Creates a proxy that uses a cache without the Memcached extension.
	 *
	 * @param ClientInterface $client Wrapped client.
	 */
	public function __construct(ClientInterface $client)
	{
		$this->client = $client;
		$this->mc = new InMemoryCache();
	}

}
