<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11832 {
public static function f11832($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l1 = 0;
$l1 = (__clz32(($l0 | 1))) ^ 31;
$l1 = ($l1 - ($l1 >> (1 & 31))) & 0xFFFFFFFF;
return ((((1 << ($l1 & 31)) & 0xFFFFFFFF) + ($l0 >> ($l1 & 31))) & 0xFFFFFFFF) >> (1 & 31);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
