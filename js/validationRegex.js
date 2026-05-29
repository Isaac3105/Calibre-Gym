export const REGEX = {
    //3 to 16 characters, letters, numbers, and underscores only
    USERNAME: /^[a-zA-Z0-9_]{3,16}$/,
    
    //minimum 8 characters, at least one letter and one number
    PASSWORD_SIMPLE: /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/,
    
    //basic email validation
    EMAIL: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,

    //weird phone number validation
    PHONE: /^\+?[0-9\s\-()]{9,20}$/
};