<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2080 {
public static function f2080($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
C2081::f2081($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C2082::f2082($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C2083::f2083($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 64; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l2 === 0);
if ($t5) { break 1; }
C2084::f2084($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t6 = $l1 + 72; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 24);
$t7 = $l1 + 68; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t8 = ($l3 === 0);
if ($t8) { break 1; }
C333::f333(($l2 + 8) & 0xFFFFFFFF);
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l4 === 0);
if ($t10) { break 2; }
C2084::f2084($l0, ($l4 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l1 + 84; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = ((unpack('V', $__astroCompiler_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l3 === 0);
if ($t14) { break 2; }
do {
do {
do {
do {
do {
$t15 = $l2; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ord($__astroCompiler_M[$t15]);
if ($t16 === 0) { break 5; } elseif ($t16 === 1) { break 1; } elseif ($t16 === 2) { break 2; } elseif ($t16 === 3) { break 3; } elseif ($t16 === 4) { break 4; } else { break 5; }
} while (false);
$t17 = (($l2 + 4) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l4 = unpack('V', $__astroCompiler_M, $t17)[1];
C2081::f2081($l0, ($l4 + 8) & 0xFFFFFFFF);
C2085::f2085($l0, ($l4 + 24) & 0xFFFFFFFF);
break 4;
} while (false);
$t18 = (($l2 + 4) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
C2081::f2081($l0, ($l4 + 8) & 0xFFFFFFFF);
$t19 = $l4 + 49; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) !== 1);
if ($t20) { break 3; }
C2085::f2085($l0, ($l4 + 24) & 0xFFFFFFFF);
break 3;
} while (false);
$t21 = (($l2 + 4) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l4 = unpack('V', $__astroCompiler_M, $t21)[1];
C2081::f2081($l0, ($l4 + 8) & 0xFFFFFFFF);
$t22 = $l4 + 49; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) !== 1);
if ($t23) { break 2; }
C2085::f2085($l0, ($l4 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$t24 = (($l2 + 4) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C2086::f2086($l0, unpack('V', $__astroCompiler_M, $t24)[1]);
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return;
} while (false);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
