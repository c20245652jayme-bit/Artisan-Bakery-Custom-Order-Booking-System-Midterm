import java.util.ArrayList;
import java.util.List;
import java.util.Scanner;

abstract class ComputerStation {
    private final String stationId;
    private double hourlyRate;
    private boolean isOccupied;
    private String customerName;
    private boolean isMember;
    private int hoursUsed;
    private double addOnTotal;
    private final List<String> addOnItems;

    public ComputerStation(String stationId, double hourlyRate) {
        if (stationId == null || stationId.isBlank()) {
            throw new IllegalArgumentException("Station ID cannot be empty.");
        }
        this.stationId = stationId.toUpperCase();
        setHourlyRate(hourlyRate);
        this.addOnItems = new ArrayList<>();
        resetSession();
    }

    private void resetSession() {
        this.isOccupied = false;
        this.customerName = "None";
        this.isMember = false;
        this.hoursUsed = 0;
        this.addOnTotal = 0.0;
        this.addOnItems.clear();
    }

    public String getStationId() { return stationId; }
    public double getHourlyRate() { return hourlyRate; }
    public boolean isOccupied() { return isOccupied; }
    public String getCustomerName() { return customerName; }
    public boolean isMember() { return isMember; }
    public int getHoursUsed() { return hoursUsed; }
    public double getAddOnTotal() { return addOnTotal; }
    public List<String> getAddOnItems() { return new ArrayList<>(addOnItems); }

    public void setHourlyRate(double hourlyRate) {
        if (hourlyRate <= 0) {
            throw new IllegalArgumentException("Hourly rate must be greater than zero.");
        }
        this.hourlyRate = hourlyRate;
    }

    public void startSession(String customerName, int hours, boolean isMember) {
        if (isOccupied) {
            throw new IllegalStateException("Station " + stationId + " is currently occupied by " + this.customerName + ".");
        }
        if (customerName == null || customerName.isBlank()) {
            throw new IllegalArgumentException("Customer name cannot be empty.");
        }
        if (hours <= 0) {
            throw new IllegalArgumentException("Session hours must be at least 1.");
        }
        this.isOccupied = true;
        this.customerName = customerName;
        this.hoursUsed = hours;
        this.isMember = isMember;
    }

    public void addOnCharge(String itemName, double price) {
        if (!isOccupied) {
            throw new IllegalStateException("Cannot add food/drinks to idle station " + stationId + ".");
        }
        if (itemName == null || itemName.isBlank() || price <= 0) {
            throw new IllegalArgumentException("Invalid add-on item or price.");
        }
        this.addOnItems.add(String.format("%s (PHP %.2f)", itemName, price));
        this.addOnTotal += price;
    }

    public abstract double calculateBaseCost();
    public abstract String getStationInfo();

    public double calculateDiscount() {
        return isMember ? calculateBaseCost() * 0.10 : 0.0;
    }

    public double calculateFinalBill() {
        return (calculateBaseCost() - calculateDiscount()) + addOnTotal;
    }

    public double endSession() {
        if (!isOccupied) {
            throw new IllegalStateException("Station " + stationId + " has no active session to bill.");
        }
        double finalAmount = calculateFinalBill();
        resetSession();
        return finalAmount;
    }

    @Override
    public String toString() {
        String status = isOccupied
                ? String.format("OCCUPIED [%s - %dh]", customerName, hoursUsed)
                : "AVAILABLE";
        return String.format("[%s] Rate: PHP %6.2f/hr | Status: %-24s | %s",
                stationId, hourlyRate, status, getStationInfo());
    }
}

class RegularPC extends ComputerStation {
    private String specs;

    public RegularPC(String stationId, double hourlyRate, String specs) {
        super(stationId, hourlyRate);
        if (specs == null || specs.isBlank()) {
            throw new IllegalArgumentException("PC specs cannot be empty.");
        }
        this.specs = specs;
    }

    @Override
    public double calculateBaseCost() {
        return getHourlyRate() * getHoursUsed();
    }

    @Override
    public String getStationInfo() {
        return "Regular PC (" + specs + ")";
    }
}

class VIPBooth extends ComputerStation {
    private String peripherals;
    private double vipRoomFee;

    public VIPBooth(String stationId, double hourlyRate, String peripherals, double vipRoomFee) {
        super(stationId, hourlyRate);
        if (peripherals == null || peripherals.isBlank()) {
            throw new IllegalArgumentException("Peripherals description cannot be empty.");
        }
        if (vipRoomFee < 0) {
            throw new IllegalArgumentException("VIP room fee cannot be negative.");
        }
        this.peripherals = peripherals;
        this.vipRoomFee = vipRoomFee;
    }

    @Override
    public double calculateBaseCost() {
        return (getHourlyRate() * getHoursUsed()) + vipRoomFee;
    }

    @Override
    public String getStationInfo() {
        return String.format("VIP Booth [%s | +PHP %.2f room fee]", peripherals, vipRoomFee);
    }
}

class CafeManager {
    private final List<ComputerStation> stations;
    private double totalDailySales;
    private int completedTransactions;

    public CafeManager() {
        this.stations = new ArrayList<>();
        this.totalDailySales = 0.0;
        this.completedTransactions = 0;
    }

    public void addStation(ComputerStation station) {
        if (station == null) {
            throw new IllegalArgumentException("Station cannot be null.");
        }
        stations.add(station);
    }

    public ComputerStation findStation(String stationId) {
        for (ComputerStation s : stations) {
            if (s.getStationId().equalsIgnoreCase(stationId.trim())) {
                return s;
            }
        }
        throw new IllegalArgumentException("Station ID '" + stationId + "' not found.");
    }

    public void displayAllStations() {
        System.out.println("\n=== CYBERBILL FLOOR STATUS (" + stations.size() + " Stations) ===");
        for (ComputerStation s : stations) {
            System.out.println(s);
        }
    }

    public void displayAvailableStations() {
        System.out.println("\n=== AVAILABLE STATIONS ===");
        for (ComputerStation s : stations) {
            if (!s.isOccupied()) {
                System.out.println(s);
            }
        }
    }

    public void startCustomerSession(String stationId, String customerName, int hours, boolean isMember) {
        ComputerStation s = findStation(stationId);
        s.startSession(customerName, hours, isMember);
        System.out.printf("SUCCESS: %s assigned to %s (%d hrs | %s)%n",
                s.getStationId(), customerName, hours, isMember ? "VIP Member -10%" : "Walk-In");
    }

    public void addFoodOrder(String stationId, String itemName, double price) {
        ComputerStation s = findStation(stationId);
        s.addOnCharge(itemName, price);
        System.out.printf("SUCCESS: Added %s (PHP %.2f) to %s%n", itemName, price, s.getStationId());
    }

    public void checkoutAndPrintReceipt(String stationId) {
        ComputerStation s = findStation(stationId);
        if (!s.isOccupied()) {
            throw new IllegalStateException("Station " + stationId + " has no active session.");
        }

        String customer = s.getCustomerName();
        int hours = s.getHoursUsed();
        boolean member = s.isMember();
        double baseCost = s.calculateBaseCost();
        double discount = s.calculateDiscount();
        double addOns = s.getAddOnTotal();
        List<String> items = s.getAddOnItems();
        double finalBill = s.endSession();

        totalDailySales += finalBill;
        completedTransactions++;

        System.out.println("\n+--------------------------------------------+");
        System.out.println("|         CYBERBILL OFFICIAL RECEIPT         |");
        System.out.println("+--------------------------------------------+");
        System.out.printf("| Station   : %-30s |%n", s.getStationId());
        System.out.printf("| Customer  : %-30s |%n", customer + (member ? " (Member)" : " (Walk-In)"));
        System.out.printf("| Duration  : %-30s |%n", hours + " hour(s)");
        System.out.printf("| Base Cost : PHP %-26.2f |%n", baseCost);
        System.out.printf("| Discount  : -PHP %-25.2f |%n", discount);
        System.out.printf("| Add-Ons   : PHP %-26.2f |%n", addOns);
        if (!items.isEmpty()) {
            System.out.printf("|   Items   : %-30s |%n", String.join(", ", items));
        }
        System.out.println("+--------------------------------------------+");
        System.out.printf("| TOTAL DUE : PHP %-26.2f |%n", finalBill);
        System.out.println("+--------------------------------------------+");
    }

    public void printDailySalesReport() {
        System.out.println("\n=== CYBERBILL DAILY SALES SUMMARY ===");
        System.out.println("Completed Sessions : " + completedTransactions);
        System.out.printf("Total Daily Sales  : PHP %.2f%n", totalDailySales);
    }
}

public class Main {
    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        CafeManager cafe = new CafeManager();

        // Register 5 Cafe Stations
        cafe.addStation(new RegularPC("PC-01", 20.00, "Core i5 / GTX 1650"));
        cafe.addStation(new RegularPC("PC-02", 20.00, "Core i5 / GTX 1650"));
        cafe.addStation(new RegularPC("PC-03", 25.00, "Ryzen 5 / RTX 3060"));
        cafe.addStation(new VIPBooth("VIP-01", 35.00, "RTX 4070 + Mechanical Gear", 15.00));
        cafe.addStation(new VIPBooth("VIP-02", 40.00, "RTX 4080 + Dual Monitor", 20.00));

        while (true) {
            System.out.println("\n==============================================");
            System.out.println("     CYBERBILL INTERNET CAFE BILLING SYSTEM   ");
            System.out.println("==============================================");
            System.out.println("1. View All Computer Stations");
            System.out.println("2. View Available Stations");
            System.out.println("3. Start Customer Session");
            System.out.println("4. Add Food / Drink Order");
            System.out.println("5. Checkout & Print Official Receipt");
            System.out.println("6. View Daily Sales Report");
            System.out.println("7. Exit");
            System.out.println("----------------------------------------------");
            System.out.print("Select an option (1-7): ");

            if (!scanner.hasNextLine()) {
                System.out.println("\n[End of input stream. Closing CyberBill cleanly.]");
                break;
            }

            String choice = scanner.nextLine().trim();
            System.out.println(choice);

            if (choice.equals("7")) {
                System.out.println("\nThank you for using CyberBill. Exiting system...");
                break;
            }

            try {
                switch (choice) {
                    case "1":
                        cafe.displayAllStations();
                        break;
                    case "2":
                        cafe.displayAvailableStations();
                        break;
                    case "3":
                        System.out.print("Enter Station ID (e.g., PC-01, VIP-01): ");
                        String startId = scanner.nextLine().trim();
                        System.out.println(startId);

                        System.out.print("Enter Customer Name: ");
                        String name = scanner.nextLine().trim();
                        System.out.println(name);

                        System.out.print("Enter Hours to Use: ");
                        int hours = Integer.parseInt(scanner.nextLine().trim());
                        System.out.println(hours);

                        System.out.print("Is VIP Member? (yes/no): ");
                        String memberAns = scanner.nextLine().trim();
                        System.out.println(memberAns);
                        boolean isMember = memberAns.equalsIgnoreCase("yes") || memberAns.equalsIgnoreCase("y");

                        cafe.startCustomerSession(startId, name, hours, isMember);
                        break;
                    case "4":
                        System.out.print("Enter Active Station ID: ");
                        String orderId = scanner.nextLine().trim();
                        System.out.println(orderId);

                        System.out.print("Enter Food/Drink Item: ");
                        String item = scanner.nextLine().trim();
                        System.out.println(item);

                        System.out.print("Enter Item Price (PHP): ");
                        double price = Double.parseDouble(scanner.nextLine().trim());
                        System.out.println(price);

                        cafe.addFoodOrder(orderId, item, price);
                        break;
                    case "5":
                        System.out.print("Enter Station ID to Checkout: ");
                        String checkoutId = scanner.nextLine().trim();
                        System.out.println(checkoutId);

                        cafe.checkoutAndPrintReceipt(checkoutId);
                        break;
                    case "6":
                        cafe.printDailySalesReport();
                        break;
                    default:
                        System.out.println("Invalid option. Please enter a number from 1 to 7.");
                }
            } catch (NumberFormatException e) {
                System.out.println("Input Error: Please enter a valid number.");
            } catch (IllegalArgumentException | IllegalStateException e) {
                System.out.println("System Alert: " + e.getMessage());
            }
        }
    }
}