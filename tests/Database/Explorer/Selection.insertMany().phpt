<?php declare(strict_types=1);

/**
 * Test: Nette\Database\Table\Selection::insertMany()
 * @dataProvider? ../databases.ini
 */

use Tester\Assert;

require __DIR__ . '/../../bootstrap.php';

$explorer = connectToDB();
$connection = $explorer->getConnection();

Nette\Database\Helpers::loadFromFile($connection, __DIR__ . "/../files/{$driverName}-nette_test1.sql");


test('inserts a list of rows and returns affected count', function () use ($explorer) {
	Assert::same(3, $explorer->table('author')->count());
	$result = $explorer->table('author')->insertMany([
		['name' => 'Catelyn Stark', 'web' => 'http://example.com', 'born' => new DateTime('2011-11-11')],
		['name' => 'Sansa Stark', 'web' => 'http://example.com', 'born' => new DateTime('2021-11-11')],
	]);
	Assert::same(2, $result);
	Assert::same(5, $explorer->table('author')->count());
});


test('works on a GroupedSelection (related)', function () use ($explorer) {
	$explorer->table('book_tag')->where('book_id', 1)->delete();

	Assert::same(4, $explorer->table('book_tag')->count());
	$result = $explorer->table('book')->get(1)->related('book_tag')->insertMany([
		['tag_id' => 21],
		['tag_id' => 22],
	]);
	Assert::same(2, $result);
	Assert::same(6, $explorer->table('book_tag')->count());
});


test('empty list inserts nothing and returns 0', function () use ($explorer) {
	$count = $explorer->table('author')->count();
	Assert::same(0, $explorer->table('author')->insertMany([]));
	Assert::same($count, $explorer->table('author')->count());
});


test('rejects a single associative row', function () use ($explorer) {
	$count = $explorer->table('author')->count();
	Assert::exception(
		fn() => $explorer->table('author')->insertMany(['name' => 'Arya Stark']),
		Nette\InvalidArgumentException::class,
	);
	Assert::same($count, $explorer->table('author')->count()); // nothing was inserted
});
