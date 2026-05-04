.PHONY: setup test
setup:
	composer install
test:
	vendor/bin/pest
