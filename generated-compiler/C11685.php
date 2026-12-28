<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11685 {
public static function f11685($l0, $l1) {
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
$l2 = unpack('V', pack('g', $l1))[1];
$l3 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = ($l1 != $l1);
if ($t1) { break 1; }
$l4 = unpack('V', pack('g', $l0))[1];
$l5 = ($l4 >> (23 & 31)) & 255;
$t2 = ($l5 !== 255);
if ($t2) { break 2; }
} while (false);
$l1 = __f32($l0 * $l1);
$s0 = __f32(__fdiv($l1, $l1));
return $s0;
} while (false);
do {
$l6 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$t3 = ($l6 > $l3);
if ($t3) { break 1; }
$s0 = (($l6 === $l3)) ? (__f32($l0 * (0.0))) : $l0;
return $s0;
} while (false);
$l6 = ($l2 >> (23 & 31)) & 255;
do {
do {
$t4 = $l5;
if ($t4) { break 1; }
$l5 = 0;
do {
$l3 = ($l4 << (9 & 31)) & 0xFFFFFFFF;
$t5 = (__s32($l3) < __s32(0));
if ($t5) { break 1; }
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$t6 = (__s32($l3) > __s32(4294967295));
if ($t6) { continue 1; }
break;
}
} while (false);
$l3 = ($l4 << (((1 - $l5) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = ($l4 & 8388607) | 8388608;
} while (false);
do {
do {
$t7 = $l6;
if ($t7) { break 1; }
$l6 = 0;
do {
$l7 = ($l2 << (9 & 31)) & 0xFFFFFFFF;
$t8 = (__s32($l7) < __s32(0));
if ($t8) { break 1; }
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l7 << (1 & 31)) & 0xFFFFFFFF;
$t9 = (__s32($l7) > __s32(4294967295));
if ($t9) { continue 1; }
break;
}
} while (false);
$l2 = ($l2 << (((1 - $l6) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = ($l2 & 8388607) | 8388608;
} while (false);
do {
$t10 = (__s32($l5) <= __s32($l6));
if ($t10) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l7 = ($l3 - $l2) & 0xFFFFFFFF;
$t11 = (__s32($l7) < __s32(0));
if ($t11) { break 1; }
$l3 = $l7;
$t12 = $l7;
if ($t12) { break 1; }
$s0 = __f32($l0 * (0.0));
return $s0;
} while (false);
$l3 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t13 = (__s32($l5) > __s32($l6));
if ($t13) { continue 1; }
break;
}
$l5 = $l6;
} while (false);
do {
$l6 = ($l3 - $l2) & 0xFFFFFFFF;
$t14 = (__s32($l6) < __s32(0));
if ($t14) { break 1; }
$l3 = $l6;
$t15 = $l6;
if ($t15) { break 1; }
$s0 = __f32($l0 * (0.0));
return $s0;
} while (false);
do {
$t16 = ($l3 > 8388607);
if ($t16) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l6 = $l3;
$l3 = ($l6 << (1 & 31)) & 0xFFFFFFFF;
$t17 = ($l6 < 4194304);
if ($t17) { continue 1; }
break;
}
} while (false);
$l6 = $l4 & 2147483648;
do {
do {
$t18 = (__s32($l5) < __s32(1));
if ($t18) { break 1; }
$l5 = (($l3 + 4286578688) & 0xFFFFFFFF) | (($l5 << (23 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l5 = $l3 >> (((1 - $l5) & 0xFFFFFFFF) & 31);
} while (false);
return unpack('g', pack('V', ($l5 | $l6)))[1];
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
