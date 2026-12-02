<?php

namespace Tests\chobie\Jira\Api\Client\Fixture;


final class InMemoryCache
{

	/**
	 * Cached responses indexed by key.
	 *
	 * @var array
	 */
	private $_entries = array();

	/**
	 * Returns a cached response or false on a cache miss.
	 *
	 * @param string $key Cache key.
	 *
	 * @return string|false
	 */
	public function get($key)
	{
		return $this->_entries[$key] ?? false;
	}

	/**
	 * Stores a response for the duration of a test.
	 *
	 * @param string  $key        Cache key.
	 * @param string  $value      Cached response.
	 * @param integer $expiration Expiration in seconds, unused by this fixture.
	 *
	 * @return boolean
	 */
	public function set($key, string $value, $expiration)
	{
		$this->_entries[$key] = $value;

		return true;
	}

}
