.DEFAULT_GOAL := help
.PHONY: help build clean docker-build serve test expected check-owner

PORT ?= 8080

help: ## List the available targets
	@grep -hE '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  %-14s %s\n", $$1, $$2}'

build: ## Build the project site inside the container
	docker compose run --rm blougly

clean: ## Remove the generated site output
	rm -rf website/public

docker-build: ## Rebuild the container image
	docker compose build

test: ## Run the test suite (installs dev dependencies first)
	docker compose run --rm blougly sh -c 'composer install --quiet --no-scripts --prefer-dist --no-progress && vendor/bin/pest'

test-regenerate-expected: ## Regenerate the golden master expected tree
	docker compose run --rm -e UPDATE_EXPECTED=1 blougly vendor/bin/pest tests/Integration

serve: ## Serve the project site locally, under its production path
	docker compose run --rm -p $(PORT):$(PORT) blougly php bin/preview.php --source=website/source --output=website/public --port=$(PORT)

check-owner: ## Check for files owned by another user, e.g. root
	@if [ "$$(id -u)" = 0 ]; then \
		echo "check-owner: running as root, every file matches trivially"; \
		exit 1; \
	fi; \
	foreign="$$(find . ! -user $$(id -un) 2>/dev/null)"; \
	if [ -z "$$foreign" ]; then \
		echo "check-owner: ok, everything is owned by $$(id -un)"; \
	else \
		echo "check-owner: $$(printf '%s\n' "$$foreign" | wc -l) files are not owned by $$(id -un)"; \
		printf '%s\n' "$$foreign" | head -5 | sed 's/^/  /'; \
		echo "  repair: sudo chown -R $$(id -un):$$(id -gn) ."; \
		exit 1; \
	fi

