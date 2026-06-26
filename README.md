# ZealPHP CLI

A command-line interface (CLI) for ZealPHP, built using Symfony Console. The CLI helps developers scaffold projects, manage the development server, monitor logs, and perform common framework tasks from the terminal.

## Features

* Create a new ZealPHP project
* Start, stop, restart, and monitor the ZealPHP server
* Development mode with route hot reload
* Daemon mode support
* Real-time log monitoring


## Repository

https://github.com/Kanish8701/zealphpcli

## Installation

### 0. Install the zealphp:

curl -fsSL https://php.zeal.ninja/install.sh | sudo bash

### 1. Clone the repository

git clone https://github.com/Kanish8701/zealphpcli.git

### 2. Install dependencies

composer install

### 3. Make the CLI executable

chmod +x /path/to/project/bin/zealphp

### 4. Add the CLI to your PATH

#### Bash

echo 'export PATH="/path/to/project/bin:$PATH"' >> ~/.bashrc

### 5. Reload your shell configuration

source ~/.bashrc

### 6. Verify installation

zealphp --help

# Usage

ZealPHP CLI — v1.0.0

Official Documentation:  <https://php.zeal.ninja

Usage:

    zealphp [command] [options]

# Commands

## Project

### Create a new project

zealphp new <project-name>

Example:

zealphp new blog-api

## Server

### Start server

zealphp start

Starts the server using:

* Default port: **8080**

### Start in development mode

zealphp start --dev

* Starts the server with route hot reload enabled.

### Start as a daemon on a custom port

zealphp start -p 4200 -d

### Stop server

Default port:

zealphp stop

Specific port:

zealphp stop -p 4200

### Restart server

Default port:

zealphp restart

Specific port:

zealphp restart -p 4200

### Check server status

zealphp status

## Logs

### Tail all logs

zealphp logs

### Tail selected logs

zealphp logs --access --debug

## Help

Display all available commands:

zealphp --help

Display help for a specific command:

zealphp <command> --help

Example:

zealphp start --help

## Built With

* PHP 8+
* Symfony Console
* Composer
