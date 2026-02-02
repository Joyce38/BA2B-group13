<?php
public class Singleton {
    // 1. Static field to hold the single instance
    private static Singleton instance;

    // 2. Private constructor to prevent instantiation from other classes
    private Singleton() {}

    // 3. Static method to provide global access point
    public static synchronized Singleton getInstance() {
        if (instance == null) {
            instance = new Singleton();
        }
        return instance;
    }

    // Example method to demonstrate functionality
    public void showMessage() {
        System.out.println("Hello from Singleton!");
    }
}

// Usage
class Main {
    public static void main(String[] args) {
        // Singleton obj = new Singleton(); // Error: Constructor is private
        Singleton instance = Singleton.getInstance();
        instance.showMessage();
    }
}
