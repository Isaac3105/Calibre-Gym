export const REGEX = {
    USERNAME: /^[a-zA-Z0-9_]{3,16}$/,
    PASSWORD_SIMPLE: /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/,
    EMAIL: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
    PHONE: /^\+?[0-9\s\-()]{9,20}$/
};