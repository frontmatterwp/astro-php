<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7477 {
public static function f7477($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l10 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l10;
C7478::f7478(($l10 + 24) & 0xFFFFFFFF, $l0);
$t0 = $l10 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l11 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l10 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
$t2 = ($l0 === $l11);
if ($t2) { break 1; }
$l12 = ($l0 + 12) & 0xFFFFFFFF;
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l13 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ((__s32($l13) < __s32(2147483652))) ? (($l13 + 2147483649) & 0xFFFFFFFF) : 0;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 4; } elseif ($t4 === 3) { break 5; } elseif ($t4 === 4) { break 6; } else { break 2; }
} while (false);
$__astroCompiler_G0 = ($l10 + 48) & 0xFFFFFFFF;
$s0 = 0;
return $s0;
} while (false);
$t5 = (($l0 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (($l0 + 8) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C7380::f7380($l9, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$l0 = $l12;
continue 6;
} while (false);
C11574::f11574(($l10 + 16) & 0xFFFFFFFF, $l3, $l4);
$t7 = $l10 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l0 === 0);
if ($t8) { break 6; }
$t9 = $l10 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C3069::f3069(($l10 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t9)[1]);
$t10 = $l10 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l0 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l0 === 0);
if ($t11) { break 7; }
$t12 = $l10 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l13 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = C7400::f7400($l0, $l13);
$t14 = $t13;
if ($t14) { break 4; }
C7380::f7380($l9, $l0, $l13);
$l0 = $l12;
continue 5;
} while (false);
C7380::f7380($l9, $l5, $l6);
$l0 = $l12;
continue 4;
} while (false);
C7380::f7380($l9, $l1, $l2);
$l0 = $l12;
continue 3;
} while (false);
C7380::f7380($l9, $l7, $l8);
$l0 = $l12;
continue 2;
} while (false);
C7479::f7479(($l10 + 36) & 0xFFFFFFFF, $l0, $l13);
$t15 = $l10 + 40; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l10 + 44; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C7380::f7380($l9, unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1]);
C7461::f7461(($l10 + 36) & 0xFFFFFFFF);
$l0 = $l12;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1198496);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1198512);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
