<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11684 {
public static function f11684($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$l2 = unpack('q', pack('e', $l1))[1];
$l3 = $l2 << (1 & 63);
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = ($l1 != $l1);
if ($t1) { break 1; }
$l4 = unpack('q', pack('e', $l0))[1];
$l6 = (((__shru64($l4, 52)) & 0xFFFFFFFF)) & 2047;
$t2 = ($l6 !== 2047);
if ($t2) { break 2; }
} while (false);
$l1 = $l0 * $l1;
$s0 = __fdiv($l1, $l1);
return $s0;
} while (false);
do {
$l5 = $l4 << (1 & 63);
$t3 = __ltu64($l3, $l5);
if ($t3) { break 1; }
$s0 = (($l5 === $l3)) ? ($l0 * (0.0)) : $l0;
return $s0;
} while (false);
$l7 = (((__shru64($l2, 52)) & 0xFFFFFFFF)) & 2047;
do {
do {
$t4 = $l6;
if ($t4) { break 1; }
$l6 = 0;
do {
$l3 = $l4 << (12 & 63);
$t5 = ($l3 < 0);
if ($t5) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l3 = $l3 << (1 & 63);
$t6 = ($l3 > -1);
if ($t6) { continue 1; }
break;
}
} while (false);
$l3 = $l4 << ((((1 - $l6) & 0xFFFFFFFF)) & 63);
break 2;
} while (false);
$l3 = ($l4 & 4503599627370495) | 4503599627370496;
} while (false);
do {
do {
$t7 = $l7;
if ($t7) { break 1; }
$l7 = 0;
do {
$l5 = $l2 << (12 & 63);
$t8 = ($l5 < 0);
if ($t8) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l5 = $l5 << (1 & 63);
$t9 = ($l5 > -1);
if ($t9) { continue 1; }
break;
}
} while (false);
$l2 = $l2 << ((((1 - $l7) & 0xFFFFFFFF)) & 63);
break 2;
} while (false);
$l2 = ($l2 & 4503599627370495) | 4503599627370496;
} while (false);
do {
$t10 = (__s32($l6) <= __s32($l7));
if ($t10) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l5 = __sub64($l3, $l2);
$t11 = ($l5 < 0);
if ($t11) { break 1; }
$l3 = $l5;
$t12 = ($l5 !== 0);
if ($t12) { break 1; }
$s0 = $l0 * (0.0);
return $s0;
} while (false);
$l3 = $l3 << (1 & 63);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t13 = (__s32($l6) > __s32($l7));
if ($t13) { continue 1; }
break;
}
$l6 = $l7;
} while (false);
do {
$l5 = __sub64($l3, $l2);
$t14 = ($l5 < 0);
if ($t14) { break 1; }
$l3 = $l5;
$t15 = ($l5 !== 0);
if ($t15) { break 1; }
$s0 = $l0 * (0.0);
return $s0;
} while (false);
do {
$t16 = __ltu64(4503599627370495, $l3);
if ($t16) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l5 = $l3;
$l3 = $l5 << (1 & 63);
$t17 = __ltu64($l5, 2251799813685248);
if ($t17) { continue 1; }
break;
}
} while (false);
$l5 = $l4 & (PHP_INT_MIN);
do {
do {
$t18 = (__s32($l6) < __s32(1));
if ($t18) { break 1; }
$l3 = (__add64($l3, -4503599627370496)) | ($l6 << (52 & 63));
break 2;
} while (false);
$l3 = __shru64($l3, (((1 - $l6) & 0xFFFFFFFF)));
} while (false);
return unpack('e', pack('q', ($l3 | $l5)))[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
