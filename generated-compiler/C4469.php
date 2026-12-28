<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4469 {
public static function f4469($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
do {
do {
do {
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l3 = __s8_32(ord($__astroCompiler_M[$t3]));
$t4 = (__s32($l3) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = C3791::f3791(($l0 + 48) & 0xFFFFFFFF);
$l2 = $t5;
$t6 = ($l2 === 4294967295);
if ($t6) { break 7; }
$t7 = C4474::f4474($l2);
$l3 = $t7;
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 2; }
$t10 = C3776::f3776($l0);
C4473::f4473(($l1 + 8) & 0xFFFFFFFF, $l0, $l2);
break 4;
} while (false);
$t11 = ($l3 === 92);
if ($t11) { break 2; }
} while (false);
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = C3776::f3776($l0);
$t14 = $l0 + 56; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 48; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C3816::f3816($t13, ($l2 - $l3) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t14)[1]) - (unpack('V', $__astroCompiler_M, $t15)[1])) & 0xFFFFFFFF);
C3573::f3573(($l0 + 152) & 0xFFFFFFFF, $t16);
$t17 = $l0 + 52; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 56; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l0 = 0;
break 3;
} while (false);
$t20 = C3787::f3787($l0);
} while (false);
$l0 = 166;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C11809::f11809(1115820);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1115836);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
