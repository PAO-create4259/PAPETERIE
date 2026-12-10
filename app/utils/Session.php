<?php

namespace app\utils;

final class Session
{
	public static function csrfToken(): string
	{
		self::start();

		$token = $_SESSION['_csrf_token'] ?? null;
		if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
			$token = bin2hex(random_bytes(32));
			$_SESSION['_csrf_token'] = $token;
		}

		return $token;
	}

	public static function csrfValid($token): bool
	{
		self::start();

		$expected = $_SESSION['_csrf_token'] ?? null;
		return is_string($token)
			&& is_string($expected)
			&& hash_equals($expected, $token);
	}

	public static function flash(string $key, string $message): void
	{
		self::start();
		$_SESSION['_flash'][$key] = $message;
	}

	private static function start(): void
	{
		if (session_status() === PHP_SESSION_DISABLED) {
			throw new \RuntimeException('Les sessions PHP sont désactivées.');
		}

		if (session_status() !== PHP_SESSION_ACTIVE && session_start() !== true) {
			throw new \RuntimeException('Impossible de démarrer la session PHP.');
		}
	}
}
