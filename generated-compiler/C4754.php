<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4754 {
public static function f4754($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C4831::f4831(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 368; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 168; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === $l2);
if ($t4) { break 1; }
do {
do {
$t5 = $l1 + 9; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l3 = __s8_32(ord($__astroCompiler_M[$t5]));
$t6 = (__s32($l3) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = ($l2 === 0);
if ($t7) { break 2; }
do {
do {
$t8 = $l0 + 164; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + $l2) & 0xFFFFFFFF;
$t9 = (($l3 + 4294967295) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l2 = __s8_32(ord($__astroCompiler_M[$t9]));
$t10 = (__s32($l2) > __s32(4294967295));
if ($t10) { break 1; }
do {
do {
$t11 = (($l3 + 4294967294) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l4 = ord($__astroCompiler_M[$t11]);
$l5 = __s8_32($l4 & 255);
$t12 = (__s32($l5) < __s32(4294967232));
if ($t12) { break 1; }
$l3 = $l4 & 31;
break 2;
} while (false);
do {
do {
$t13 = (($l3 + 4294967293) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l4 = ord($__astroCompiler_M[$t13]);
$l6 = __s8_32($l4 & 255);
$t14 = (__s32($l6) <= __s32(4294967231));
if ($t14) { break 1; }
$l3 = $l4 & 15;
break 2;
} while (false);
$t15 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l3 = ((((ord($__astroCompiler_M[$t15])) & 7) << (6 & 31)) & 0xFFFFFFFF) | ($l6 & 63);
} while (false);
$l3 = (($l3 << (6 & 31)) & 0xFFFFFFFF) | ($l5 & 63);
} while (false);
$l4 = (($l3 << (6 & 31)) & 0xFFFFFFFF) | ($l2 & 63);
$t16 = ($l3 >= 2);
if ($t16) { break 2; }
$l2 = $l4;
} while (false);
$t17 = C4878::f4878($l2);
$t18 = $t17;
if ($t18) { break 4; }
break 5;
} while (false);
$t19 = (($l4 & 2097150) === 8204);
if ($t19) { break 3; }
$t20 = ((($l3 > 14343)) ? 1078976 : ((($l3 >> (3 & 31)) + 1184576) & 0xFFFFFFFF)); if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = (((((ord($__astroCompiler_M[$t20])) << (5 & 31)) & 0xFFFFFFFF) + (($l4 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1186560; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((((ord($__astroCompiler_M[$t21])) >> (($l2 & 7) & 31)) & 1) === 0);
if ($t22) { break 4; }
break 3;
} while (false);
$t23 = C4878::f4878($l3);
$t24 = $t23;
if ($t24) { break 2; }
break 3;
} while (false);
C11809::f11809(1140660);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4769::f4769($l0);
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
