<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

if (! function_exists('esp32_discovery_storage_path')) {
	function esp32_discovery_storage_path(): string
	{
		return WRITEPATH . 'data/esp32_base_url.txt';
	}
}

if (! function_exists('esp32_remember_base_url_from_ip')) {
	function esp32_remember_base_url_from_ip(string $ipAddress): void
	{
		$ipAddress = trim($ipAddress);
		if ($ipAddress === '') {
			return;
		}

		// Ignore local/invalid addresses.
		if (! filter_var($ipAddress, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
			return;
		}

		if ($ipAddress === '127.0.0.1' || $ipAddress === '0.0.0.0') {
			return;
		}

		$baseUrl = 'http://' . $ipAddress;
		$storagePath = esp32_discovery_storage_path();
		$storageDir = dirname($storagePath);

		if (! is_dir($storageDir) && ! mkdir($storageDir, 0755, true) && ! is_dir($storageDir)) {
			return;
		}

		@file_put_contents($storagePath, $baseUrl);
	}
}

if (! function_exists('esp32_base_url')) {
	function esp32_base_url(string $path = ''): string
	{
		$configuredBaseUrl = trim((string) (env('ESP32_BASE_URL') ?: ''));
		$configuredBaseUrl = rtrim($configuredBaseUrl, '/');

		$discoveredBaseUrl = '';
		$storagePath = esp32_discovery_storage_path();
		if (is_file($storagePath)) {
			$storedValue = trim((string) @file_get_contents($storagePath));
			if ($storedValue !== '' && filter_var($storedValue, FILTER_VALIDATE_URL)) {
				$discoveredBaseUrl = rtrim($storedValue, '/');
			}
		}

		$defaultBaseUrl = 'http://10.33.218.223';
		$baseUrl = $discoveredBaseUrl !== ''
			? $discoveredBaseUrl
			: ($configuredBaseUrl !== '' ? $configuredBaseUrl : $defaultBaseUrl);

		if ($path === '') {
			return $baseUrl;
		}

		return $baseUrl . '/' . ltrim($path, '/');
	}
}

if (! function_exists('fingerprint_access_overrides_storage_path')) {
	function fingerprint_access_overrides_storage_path(): string
	{
		return WRITEPATH . 'data/fingerprint_access_overrides.json';
	}
}

if (! function_exists('fingerprint_load_access_overrides')) {
	function fingerprint_load_access_overrides(): array
	{
		$storagePath = fingerprint_access_overrides_storage_path();
		if (! is_file($storagePath)) {
			return [];
		}

		$content = @file_get_contents($storagePath);
		if (! is_string($content) || trim($content) === '') {
			return [];
		}

		$decoded = json_decode($content, true);
		if (! is_array($decoded)) {
			return [];
		}

		$normalized = [];
		foreach ($decoded as $tenantId => $row) {
			$tenantKey = trim((string) $tenantId);
			if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
				continue;
			}

			$enabled = true;
			if (is_array($row) && array_key_exists('enabled', $row)) {
				$enabled = (bool) $row['enabled'];
			} elseif (is_bool($row)) {
				$enabled = $row;
			}

			$normalized[$tenantKey] = [
				'enabled' => $enabled,
				'updated_at' => is_array($row) && isset($row['updated_at']) ? (string) $row['updated_at'] : '',
			];
		}

		return $normalized;
	}
}

if (! function_exists('fingerprint_save_access_overrides')) {
	function fingerprint_save_access_overrides(array $overrides): bool
	{
		$storagePath = fingerprint_access_overrides_storage_path();
		$storageDir = dirname($storagePath);

		if (! is_dir($storageDir) && ! mkdir($storageDir, 0755, true) && ! is_dir($storageDir)) {
			return false;
		}

		$normalized = [];
		foreach ($overrides as $tenantId => $row) {
			$tenantKey = trim((string) $tenantId);
			if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
				continue;
			}

			$enabled = true;
			$updatedAt = date('Y-m-d H:i:s');

			if (is_array($row)) {
				if (array_key_exists('enabled', $row)) {
					$enabled = (bool) $row['enabled'];
				}
				if (isset($row['updated_at']) && trim((string) $row['updated_at']) !== '') {
					$updatedAt = (string) $row['updated_at'];
				}
			} elseif (is_bool($row)) {
				$enabled = $row;
			}

			if ($enabled) {
				continue;
			}

			$normalized[$tenantKey] = [
				'enabled' => false,
				'updated_at' => $updatedAt,
			];
		}

		return @file_put_contents(
			$storagePath,
			json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
		) !== false;
	}
}

if (! function_exists('fingerprint_is_tenant_access_enabled')) {
	function fingerprint_is_tenant_access_enabled($tenantId, ?array $overrides = null): bool
	{
		$tenantKey = trim((string) $tenantId);
		if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
			return true;
		}

		$resolvedOverrides = is_array($overrides) ? $overrides : fingerprint_load_access_overrides();
		if (! isset($resolvedOverrides[$tenantKey])) {
			return true;
		}

		$row = $resolvedOverrides[$tenantKey];
		if (is_array($row) && array_key_exists('enabled', $row)) {
			return (bool) $row['enabled'];
		}

		if (is_bool($row)) {
			return $row;
		}

		return true;
	}
}

if (! function_exists('fingerprint_set_tenant_access_enabled')) {
	function fingerprint_set_tenant_access_enabled($tenantId, bool $enabled): bool
	{
		$tenantKey = trim((string) $tenantId);
		if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
			return false;
		}

		$overrides = fingerprint_load_access_overrides();

		if ($enabled) {
			unset($overrides[$tenantKey]);
		} else {
			$overrides[$tenantKey] = [
				'enabled' => false,
				'updated_at' => date('Y-m-d H:i:s'),
			];
		}

		return fingerprint_save_access_overrides($overrides);
	}
}

if (! function_exists('fingerprint_overdue_manual_overrides_storage_path')) {
	function fingerprint_overdue_manual_overrides_storage_path(): string
	{
		return WRITEPATH . 'data/fingerprint_overdue_manual_overrides.json';
	}
}

if (! function_exists('fingerprint_load_overdue_manual_overrides')) {
	function fingerprint_load_overdue_manual_overrides(): array
	{
		$storagePath = fingerprint_overdue_manual_overrides_storage_path();
		if (! is_file($storagePath)) {
			return [];
		}

		$content = @file_get_contents($storagePath);
		if (! is_string($content) || trim($content) === '') {
			return [];
		}

		$decoded = json_decode($content, true);
		if (! is_array($decoded)) {
			return [];
		}

		$normalized = [];
		foreach ($decoded as $tenantId => $row) {
			$tenantKey = trim((string) $tenantId);
			if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
				continue;
			}

			$enabled = true;
			if (is_array($row) && array_key_exists('enabled', $row)) {
				$enabled = (bool) $row['enabled'];
			} elseif (is_bool($row)) {
				$enabled = $row;
			}

			if (! $enabled) {
				continue;
			}

			$normalized[$tenantKey] = [
				'enabled' => true,
				'updated_at' => is_array($row) && isset($row['updated_at']) ? (string) $row['updated_at'] : '',
			];
		}

		return $normalized;
	}
}

if (! function_exists('fingerprint_save_overdue_manual_overrides')) {
	function fingerprint_save_overdue_manual_overrides(array $overrides): bool
	{
		$storagePath = fingerprint_overdue_manual_overrides_storage_path();
		$storageDir = dirname($storagePath);

		if (! is_dir($storageDir) && ! mkdir($storageDir, 0755, true) && ! is_dir($storageDir)) {
			return false;
		}

		$normalized = [];
		foreach ($overrides as $tenantId => $row) {
			$tenantKey = trim((string) $tenantId);
			if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
				continue;
			}

			$enabled = true;
			$updatedAt = date('Y-m-d H:i:s');

			if (is_array($row)) {
				if (array_key_exists('enabled', $row)) {
					$enabled = (bool) $row['enabled'];
				}
				if (isset($row['updated_at']) && trim((string) $row['updated_at']) !== '') {
					$updatedAt = (string) $row['updated_at'];
				}
			} elseif (is_bool($row)) {
				$enabled = $row;
			}

			if (! $enabled) {
				continue;
			}

			$normalized[$tenantKey] = [
				'enabled' => true,
				'updated_at' => $updatedAt,
			];
		}

		return @file_put_contents(
			$storagePath,
			json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
		) !== false;
	}
}

if (! function_exists('fingerprint_is_tenant_overdue_manual_enabled')) {
	function fingerprint_is_tenant_overdue_manual_enabled($tenantId, ?array $overrides = null): bool
	{
		$tenantKey = trim((string) $tenantId);
		if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
			return false;
		}

		$resolvedOverrides = is_array($overrides) ? $overrides : fingerprint_load_overdue_manual_overrides();
		if (! isset($resolvedOverrides[$tenantKey])) {
			return false;
		}

		$row = $resolvedOverrides[$tenantKey];
		if (is_array($row) && array_key_exists('enabled', $row)) {
			return (bool) $row['enabled'];
		}

		if (is_bool($row)) {
			return $row;
		}

		return false;
	}
}

if (! function_exists('fingerprint_set_tenant_overdue_manual_enabled')) {
	function fingerprint_set_tenant_overdue_manual_enabled($tenantId, bool $enabled): bool
	{
		$tenantKey = trim((string) $tenantId);
		if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
			return false;
		}

		$overrides = fingerprint_load_overdue_manual_overrides();

		if ($enabled) {
			$overrides[$tenantKey] = [
				'enabled' => true,
				'updated_at' => date('Y-m-d H:i:s'),
			];
		} else {
			unset($overrides[$tenantKey]);
		}

		return fingerprint_save_overdue_manual_overrides($overrides);
	}
}

if (! function_exists('pin_access_overrides_storage_path')) {
	function pin_access_overrides_storage_path(): string
	{
		return WRITEPATH . 'data/pin_access_overrides.json';
	}
}

if (! function_exists('pin_load_access_overrides')) {
	function pin_load_access_overrides(): array
	{
		$storagePath = pin_access_overrides_storage_path();
		if (! is_file($storagePath)) {
			return [];
		}

		$content = @file_get_contents($storagePath);
		if (! is_string($content) || trim($content) === '') {
			return [];
		}

		$decoded = json_decode($content, true);
		if (! is_array($decoded)) {
			return [];
		}

		$normalized = [];
		foreach ($decoded as $tenantId => $row) {
			$tenantKey = trim((string) $tenantId);
			if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
				continue;
			}

			$enabled = true;
			if (is_array($row) && array_key_exists('enabled', $row)) {
				$enabled = (bool) $row['enabled'];
			} elseif (is_bool($row)) {
				$enabled = $row;
			}

			$normalized[$tenantKey] = [
				'enabled' => $enabled,
				'updated_at' => is_array($row) && isset($row['updated_at']) ? (string) $row['updated_at'] : '',
			];
		}

		return $normalized;
	}
}

if (! function_exists('pin_save_access_overrides')) {
	function pin_save_access_overrides(array $overrides): bool
	{
		$storagePath = pin_access_overrides_storage_path();
		$storageDir = dirname($storagePath);

		if (! is_dir($storageDir) && ! mkdir($storageDir, 0755, true) && ! is_dir($storageDir)) {
			return false;
		}

		$normalized = [];
		foreach ($overrides as $tenantId => $row) {
			$tenantKey = trim((string) $tenantId);
			if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
				continue;
			}

			$enabled = true;
			$updatedAt = date('Y-m-d H:i:s');

			if (is_array($row)) {
				if (array_key_exists('enabled', $row)) {
					$enabled = (bool) $row['enabled'];
				}
				if (isset($row['updated_at']) && trim((string) $row['updated_at']) !== '') {
					$updatedAt = (string) $row['updated_at'];
				}
			} elseif (is_bool($row)) {
				$enabled = $row;
			}

			if ($enabled) {
				continue;
			}

			$normalized[$tenantKey] = [
				'enabled' => false,
				'updated_at' => $updatedAt,
			];
		}

		return @file_put_contents(
			$storagePath,
			json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
		) !== false;
	}
}

if (! function_exists('pin_is_tenant_access_enabled')) {
	function pin_is_tenant_access_enabled($tenantId, ?array $overrides = null): bool
	{
		$tenantKey = trim((string) $tenantId);
		if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
			return true;
		}

		$resolvedOverrides = is_array($overrides) ? $overrides : pin_load_access_overrides();
		if (! isset($resolvedOverrides[$tenantKey])) {
			return true;
		}

		$row = $resolvedOverrides[$tenantKey];
		if (is_array($row) && array_key_exists('enabled', $row)) {
			return (bool) $row['enabled'];
		}

		if (is_bool($row)) {
			return $row;
		}

		return true;
	}
}

if (! function_exists('pin_set_tenant_access_enabled')) {
	function pin_set_tenant_access_enabled($tenantId, bool $enabled): bool
	{
		$tenantKey = trim((string) $tenantId);
		if ($tenantKey === '' || ! ctype_digit($tenantKey)) {
			return false;
		}

		$overrides = pin_load_access_overrides();

		if ($enabled) {
			unset($overrides[$tenantKey]);
		} else {
			$overrides[$tenantKey] = [
				'enabled' => false,
				'updated_at' => date('Y-m-d H:i:s'),
			];
		}

		return pin_save_access_overrides($overrides);
	}
}
