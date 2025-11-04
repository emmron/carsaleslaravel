# Telegram Group Finder - Blockchain-Verified Group Snapshots

A Laravel-based application for discovering Telegram groups with blockchain-verified historical snapshots. This application allows users to track and verify Telegram group information over time using blockchain technology for immutable record-keeping.

## Features

### Core Features
- **Telegram Group Discovery**: Browse and search through a database of Telegram groups
- **Blockchain Verification**: Group snapshots are hashed and stored on blockchain for immutability
- **Historical Snapshots**: Take and store periodic snapshots of group information
- **User Authentication**: Secure user registration and login system
- **Search & Filter**: Advanced search with filters by type, verification status, and keywords

### Technical Features
- **Telegram Bot API Integration**: Fetch real-time group information
- **Web3/Blockchain Integration**: Store snapshot hashes on Ethereum (or compatible networks)
- **Merkle Tree Verification**: Use Merkle roots for efficient data verification
- **Snapshot Comparison**: Compare historical snapshots to track group growth
- **JSON Export**: Download verified snapshots as JSON files

## Architecture

### Models
- **TelegramGroup**: Stores Telegram group information
- **GroupSnapshot**: Historical snapshots of group data
- **BlockchainRecord**: Blockchain transaction records for verification
- **User**: User authentication and group ownership

### Services
- **TelegramService**: Handles Telegram Bot API integration
- **BlockchainService**: Manages blockchain transactions and verification

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL 8.0
- Docker (optional, for containerized setup)
- Telegram Bot Token (from [@BotFather](https://t.me/botfather))
- Infura Account (or other Ethereum node provider)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd carsaleslaravel
   ```

2. **Install dependencies**
   ```bash
   php composer.phar install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   ```

4. **Update .env with your credentials**
   ```env
   # Database
   DB_DATABASE=telegram_group_finder
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_db_password

   # Telegram Bot
   TELEGRAM_BOT_TOKEN=your_bot_token_here
   TELEGRAM_BOT_USERNAME=your_bot_username

   # Blockchain (Ethereum/Infura)
   BLOCKCHAIN_NETWORK=https://mainnet.infura.io/v3/YOUR_INFURA_PROJECT_ID
   BLOCKCHAIN_PRIVATE_KEY=your_private_key_here
   BLOCKCHAIN_FROM_ADDRESS=your_ethereum_address_here
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Start the application**
   ```bash
   php artisan serve
   ```

   Or using Docker:
   ```bash
   docker-compose up -d
   ```

## Usage

### For Users

1. **Register an Account**: Create an account to add and manage groups
2. **Add Groups**: Add Telegram groups you've been part of
3. **Create Snapshots**: Take snapshots of group data to preserve history
4. **Verify on Blockchain**: Snapshots are automatically submitted to blockchain
5. **Search & Discover**: Find groups by name, type, or verification status

### For Developers

#### Creating a Snapshot
```php
use App\Services\TelegramService;
use App\Services\BlockchainService;

$telegramService = new TelegramService();
$blockchainService = new BlockchainService();

// Fetch group info
$chatInfo = $telegramService->getChatInfo($groupId);

// Create snapshot
$snapshot = GroupSnapshot::create([...]);

// Store on blockchain
$blockchainRecord = $blockchainService->storeSnapshotOnBlockchain($snapshot);
```

#### Verifying a Snapshot
```php
$blockchainService = new BlockchainService();

// Verify integrity
$isValid = $blockchainService->verifySnapshotIntegrity($snapshot);

// Verify blockchain record
$isVerified = $blockchainService->verifyBlockchainRecord($record);
```

## API Endpoints

### Public Routes
- `GET /` - Home page with group listings
- `GET /groups` - Browse all groups
- `GET /groups/{id}` - View group details
- `GET /search` - Search groups
- `GET /snapshots` - View all snapshots
- `GET /snapshots/{id}` - View snapshot details

### Authenticated Routes
- `POST /groups` - Add new group
- `PUT /groups/{id}` - Update group
- `DELETE /groups/{id}` - Delete group
- `POST /groups/{id}/sync` - Sync from Telegram
- `POST /groups/{id}/snapshots` - Create snapshot
- `POST /snapshots/{id}/verify` - Verify snapshot
- `GET /snapshots/{id}/download` - Download snapshot JSON

## Technologies

### Backend
- **Laravel 11**: PHP web framework
- **PHP 8.2**: Programming language
- **MySQL 8.0**: Database
- **longman/telegram-bot**: Telegram Bot API library
- **web3p/web3.php**: Ethereum Web3 integration

### Frontend
- **Tailwind CSS**: Utility-first CSS framework
- **Blade Templates**: Laravel templating engine

### Blockchain
- **Ethereum**: Blockchain network (mainnet/testnet)
- **Infura**: Ethereum node provider
- **SHA-256**: Cryptographic hashing
- **Merkle Trees**: Data verification structure

### DevOps
- **Docker**: Containerization
- **Nginx**: Web server
- **PHP-FPM**: PHP FastCGI Process Manager

## Database Schema

### telegram_groups
- Group metadata (ID, title, description, username)
- Member count and type
- Verification status
- Last snapshot timestamp

### group_snapshots
- Historical group data
- SHA-256 hash of snapshot
- Member count at time of snapshot
- Blockchain verification status
- Transaction hash

### blockchain_records
- Transaction hash and block number
- Network and confirmation count
- Data hash and Merkle root
- Verification status and timestamp

## Security Considerations

1. **Private Keys**: Never commit private keys to version control
2. **Bot Token**: Keep your Telegram bot token secure
3. **Environment Variables**: Use `.env` for sensitive configuration
4. **HTTPS**: Always use HTTPS in production
5. **Rate Limiting**: Implement rate limiting for API endpoints

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-source and available under the MIT License.

## Support

For support, please open an issue in the GitHub repository or contact the maintainers.

## Roadmap

- [ ] MTProto API integration for full group access
- [ ] Real-time group monitoring
- [ ] Advanced analytics dashboard
- [ ] Multi-blockchain support (Polygon, BSC)
- [ ] Mobile app (React Native)
- [ ] Group recommendation system
- [ ] Telegram Login Widget integration
- [ ] GraphQL API