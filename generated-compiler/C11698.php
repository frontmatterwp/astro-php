<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11698 {
public static function f11698($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
do {
do {
$t0 = (__s32($l1) < __s32(1024));
if ($t0) { break 1; }
$l0 = $l0 * (8.98846567431158E+307);
do {
$t1 = ($l1 >= 2047);
if ($t1) { break 1; }
$l1 = ($l1 + 4294966273) & 0xFFFFFFFF;
break 3;
} while (false);
$l0 = $l0 * (8.98846567431158E+307);
$l1 = (((($l1 < 3069)) ? $l1 : 3069) + 4294965250) & 0xFFFFFFFF;
break 2;
} while (false);
$t2 = (__s32($l1) > __s32(4294966273));
if ($t2) { break 1; }
$l0 = $l0 * (2.004168360008973E-292);
do {
$t3 = ($l1 <= 4294965304);
if ($t3) { break 1; }
$l1 = ($l1 + 969) & 0xFFFFFFFF;
break 2;
} while (false);
$l0 = $l0 * (2.004168360008973E-292);
$l1 = (((($l1 > 4294964336)) ? $l1 : 4294964336) + 1938) & 0xFFFFFFFF;
} while (false);
return $l0 * (unpack('e', pack('q', (((($l1 + 1023) & 0xFFFFFFFF)) << (52 & 63))))[1]);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
