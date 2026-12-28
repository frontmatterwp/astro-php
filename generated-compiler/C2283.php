<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2283 {
public static function f2283($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
C2266::f2266($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 255);
if ($t1) { break 1; }
C2173::f2173($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
$t2 = $l1 + 84; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = ((unpack('V', $__astroCompiler_M, $t3)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } elseif ($t7 === 2) { break 4; } else { break 6; }
} while (false);
return;
} while (false);
$t8 = (($l1 + 4) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 42; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 0);
if ($t10) { break 4; }
break 3;
} while (false);
$t11 = (($l1 + 4) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 49; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ord($__astroCompiler_M[$t12]);
if ($t13) { break 2; }
break 3;
} while (false);
$t14 = (($l1 + 4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l3 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l3 + 49; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) === 0);
if ($t16) { break 2; }
} while (false);
C2266::f2266($l0, ($l3 + 8) & 0xFFFFFFFF);
$t17 = (($l1 + 4) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C2359::f2359($l0, ((unpack('V', $__astroCompiler_M, $t17)[1]) + 24) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
