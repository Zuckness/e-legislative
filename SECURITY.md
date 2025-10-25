# Security Policy

## 🔒 Sensitive Files That Should NEVER Be Committed to GitHub

### **Why These Files Are Sensitive:**

#### 1. **Environment Files (.env, .env.production, .env.local)**
**Contains:**
- Database passwords
- Application encryption keys
- API keys and secrets
- Email credentials
- Production URLs and credentials

**Risk:** Exposing these allows full access to your database, email systems, and application secrets.

#### 2. **Database Files (database.sqlite, *.sqlite)**
**Contains:**
- All user data
- Personal information
- System configurations
- Potentially confidential resolution documents

**Risk:** Complete data breach including personal and governmental information.

#### 3. **Storage Files (/storage/app/public/resolutions/\*)**
**Contains:**
- Uploaded PDF documents
- Potentially confidential government documents
- File metadata and paths

**Risk:** Exposure of confidential government documents and resolutions.

#### 4. **Vendor Directory (/vendor/)**
**Contains:**
- Third-party packages with potential security vulnerabilities
- Large files that don't need version control

**Risk:** Security vulnerabilities and massive repository size.

#### 5. **Log Files (*.log, /storage/logs/\*)**
**Contains:**
- User activity logs
- Error messages with sensitive data
- Database queries and parameters
- System information

**Risk:** Information disclosure and potential credential exposure.

## ✅ Safe Files to Commit

### **These are safe and should be included:**
- Source code files (.php, .js, .css)
- Migration files (database structure only)
- Configuration templates (.env.example)
- Public assets (images, fonts)
- Documentation (README.md, etc.)

## 🛡️ Security Best Practices

### **Before Publishing to GitHub:**

1. **Double-check .gitignore**
   ```bash
   # Review what will be committed
   git status
   git ls-files --ignored --exclude-standard
   ```

2. **Remove sensitive data if accidentally committed**
   ```bash
   # Remove from git history
   git filter-branch --index-filter 'git rm --cached --ignore-unmatch .env' HEAD
   ```

3. **Use environment templates**
   - Commit `.env.example` with placeholder values
   - Never commit `.env` with real credentials

4. **Secure production deployment**
   - Use different credentials for production
   - Enable HTTPS/SSL certificates
   - Regular security updates

### **Environment Variable Security:**

#### **Development (.env.example)**
```env
DB_USERNAME=your_username
DB_PASSWORD=your_password
APP_KEY=
```

#### **Production (never commit)**
```env
DB_USERNAME=secure_prod_user
DB_PASSWORD=complex_secure_password_123!@#
APP_KEY=base64:generated_encryption_key
```

## 🚨 What to Do If Sensitive Data Is Exposed

1. **Immediately change all passwords and keys**
2. **Revoke any API keys or tokens**
3. **Review access logs for unauthorized access**
4. **Clean git history if needed**
5. **Notify relevant stakeholders**

## 📞 Reporting Security Vulnerabilities

If you discover a security vulnerability, please:

1. **DO NOT** open a public issue
2. Email directly to: [security@your-domain.com](mailto:security@your-domain.com)
3. Include detailed reproduction steps
4. Allow reasonable time for response before disclosure

## 🔐 Additional Security Measures

### **For Production Servers:**
- Use strong, unique passwords
- Enable two-factor authentication
- Regular security updates
- Firewall configuration
- Regular backups
- SSL/TLS certificates
- Database encryption at rest

### **For Development:**
- Use local development environments
- Don't use production data in development
- Regular dependency updates
- Code reviews before commits

---

**Remember: Security is everyone's responsibility!** 🛡️