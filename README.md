# Lendable Fee Calculator

This project is a **command-line tool** that calculates the correct **loan fee** based on:
- The **loan amount** (between **£1,000** and **£20,000**)
- The **loan term** (**12** or **24 months**)

It follows the rules provided in the Lendable interview brief and includes **tests** to make sure the results are correct for every case.

---

## **How It Works**

You give the tool:
1. A **loan amount** (e.g. `11500.00`)
2. A **loan term** (either `12` or `24` months)

It then:
- Finds the right **fee** based on the fee table.
- If the amount is **between breakpoints**, it **interpolates** (calculates a fee between two known points).
- Rounds the fee **up** so that **loan + fee** is **always divisible by £5**.
- Prints the fee formatted to **two decimal places**, without symbols.

---

### **Examples**

| **Loan Amount** | **Term (Months)** | **Fee**  |
|---------------|---------------------|-----------|
| £11,500.00    | 24                  | £460.00   |
| £19,250.00    | 12                  | £385.00   |
| £10,500.00    | 24                  | £420.00   |

**Command:**
```bash
bin/calculate-fee 11500.00 24
```
**Output:**
```
460.00
```

---

## **Business Rules Implemented**

### **1. Loan Range**
- Minimum loan: **£1,000**
- Maximum loan: **£20,000**
- If the amount is outside this range, the tool prints an **error** and exits.

---

### **2. Loan Term**
- Only two terms are supported:
  - **12 months**
  - **24 months**
- If you enter any other number (e.g. `18`), the tool will **reject it**.

---

### **3. Fee Tables**
The fee is **not calculated with a formula**.  
It comes from a **table of breakpoints**:

**Example for 12-month loans:**
| Amount | Fee |
|--------|-----|
| 1,000  | 50  |
| 2,000  | 90  |
| 3,000  | 90  |
| ...    | ... |
| 20,000 | 400 |

---

### **4. Interpolation (Amounts Between Breakpoints)**

If the loan amount isn’t exactly on the table, the fee is **calculated between two closest amounts**.

**Example:**
- For **£10,500** on a **24-month loan**:
  - At £10,000 → fee = £400
  - At £11,000 → fee = £440
  - £10,500 is halfway between → **£420.00**

---

### **5. Rounding Rule**

After finding the raw fee, the final fee is **rounded up** so that:

> **loan + fee is exactly divisible by £5**

**Example:**
- Loan: **£11,001.00**
- Raw fee: **£440.04**
- Rounded fee: **£440.05**
- Total = £11,441.05 → divisible by £5 ✅

---

## **How to Run**

### **1. Calculate a Fee**
```bash
bin/calculate-fee <amount> <term>
```

**Examples:**
```bash
bin/calculate-fee 11500.00 24   # Outputs 460.00
bin/calculate-fee 19250.00 12   # Outputs 385.00
```

---

### **2. Handle Errors**
```bash
bin/calculate-fee 999.00 12
```
**Output:**
```
Amount must be between 1,000.00 and 20,000.00
```

```bash
bin/calculate-fee 10000.00 18
```
**Output:**
```
Invalid term: 18. Only 12 or 24 allowed.
```

---

## **How to Run Tests**

Run all tests:
```bash
./vendor/bin/phpunit
```

Run with detailed output:
```bash
./vendor/bin/phpunit --testdox
```

---

## **Testing Strategy**

This project includes several types of tests to make sure the calculator is **correct and reliable**:

- **Golden tests**  
  Check the exact examples provided in the brief.

- **Interpolation tests**  
  Check amounts between breakpoints.

- **Rounding tests**  
  Verify that **loan + fee** is **always divisible by £5**.

- **Integration tests**  
  Test the CLI tool end-to-end.

- **Edge case tests**  
  Validate invalid inputs:
  - Amounts too small or too large.
  - Invalid decimal formats.
  - Unsupported loan terms.
  - Non-numeric amounts.

---

## **Extensibility**

The solution is **designed for future changes**:
- The **fee schedule** is loaded via a **repository** → easy to swap for a **database** or **API** later.
- The **rounding policy** is separate → can support **different rules** if business logic changes.
- Uses a **money library** → avoids floating-point rounding issues.

---

## **Summary**

- ✅ Correctly implements **all business rules**  
- ✅ Handles **edge cases** and **invalid inputs**  
- ✅ Tested thoroughly for accuracy and reliability  
- ✅ Clean and extensible design  

This project focuses on **correctness**, **clarity**, and **maintainability**.
