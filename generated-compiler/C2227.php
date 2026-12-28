<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2227 {
public static function f2227($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967264) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 9; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 7; } elseif ($t1 === 8) { break 6; } else { break 1; }
} while (false);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C2225::f2225($l0, ((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C2283::f2283($l0, unpack('V', $__astroCompiler_M, $t3)[1]);
return;
} while (false);
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 1; }
C2106::f2106($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C2105::f2105($l0, ($l2 + 40) & 0xFFFFFFFF);
return;
} while (false);
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C2346::f2346($l0, unpack('V', $__astroCompiler_M, $t7)[1]);
return;
} while (false);
$t8 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l2 + 48; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t9)[1]), 28);
$t10 = $l2 + 44; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l2 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l1 === 0);
if ($t11) { break 5; }
do {
$t12 = (($l2 + 4294967288) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 3);
if ($t13) { break 1; }
$t14 = (($l2 + 4294967292) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C2279::f2279($l0, ((unpack('V', $__astroCompiler_M, $t14)[1]) + 24) & 0xFFFFFFFF);
} while (false);
do {
$t15 = $l2; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) === 255);
if ($t16) { break 1; }
C2173::f2173($l0, $l2);
} while (false);
$l1 = ($l1 + 4294967268) & 0xFFFFFFFF;
$l2 = ($l2 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l2 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l2 + 36; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) !== 2);
if ($t19) { break 3; }
$t20 = $l2 + 40; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C333::f333(((unpack('V', $__astroCompiler_M, $t20)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C2189::f2189($l0, ((unpack('V', $__astroCompiler_M, $t21)[1]) + 40) & 0xFFFFFFFF);
return;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t22 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l2 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l2 + 44; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l3 = ord($__astroCompiler_M[$t23]);
$l1 = (int)(($l3 === 2));
$t24 = C1013::f1013(($l1) ? 0 : (($l2 + 44) & 0xFFFFFFFF));
$t25 = $l1;
if ($t25) { break 2; }
$l2 = ($l2 + 48) & 0xFFFFFFFF;
$t26 = (($l3 & 1) === 0);
if ($t26) { continue 1; }
break;
}
$t27 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C2189::f2189($l0, ((unpack('V', $__astroCompiler_M, $t27)[1]) + 24) & 0xFFFFFFFF);
return;
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
