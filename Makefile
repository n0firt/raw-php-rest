# Production
prod-up:
	docker-compose -f docker-compose.prod.yml --env-file .env up -d --build

prod-down:
	docker-compose -f docker-compose.prod.yml --env-file .env down

prod-logs:
	docker-compose -f docker-compose.prod.yml --env-file .env logs -f

prod-shell:
	docker-compose -f docker-compose.prod.yml --env-file .env exec php sh

prod-db-shell:
	docker-compose -f docker-compose.prod.yml --env-file .env exec postgres psql -U postgres -d raw_php_rest

# Test
test-up:
	docker-compose -f docker-compose.test.yml --env-file .env.test up -d --build

test-down:
	docker-compose -f docker-compose.test.yml --env-file .env.test down

test-logs:
	docker-compose -f docker-compose.test.yml --env-file .env.test logs -f

test-shell:
	docker-compose -f docker-compose.test.yml --env-file .env.test exec php sh

test-db-shell:
	docker-compose -f docker-compose.test.yml --env-file .env.test exec postgres psql -U postgres -d raw_php_rest_test

test-unit:
	docker-compose -f docker-compose.test.yml --env-file .env.test exec php vendor/bin/phpunit tests/

test-http:
	docker-compose -f docker-compose.test.yml --env-file .env.test exec php php http-tests/run.php

test: test-up test-unit test-http

# Common
composer-install:
	docker-compose -f docker-compose.prod.yml --env-file .env run --rm php composer install

composer-install-test:
	docker-compose -f docker-compose.test.yml --env-file .env.test run --rm php composer install

.PHONY: prod-up prod-down prod-logs prod-shell prod-db-shell \
        test-up test-down test-logs test-shell test-db-shell test-unit test-http test \
        composer-install composer-install-test
