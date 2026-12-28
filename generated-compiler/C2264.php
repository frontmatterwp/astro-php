<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2264 {
public static function f2264($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) + 4294967264) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 9; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 7; } else { break 1; }
} while (false);
C2262::f2262($l0, ($l2 + 8) & 0xFFFFFFFF);
return;
} while (false);
C2096::f2096($l0, $l2, 4);
return;
} while (false);
C2339::f2339($l0, $l2);
return;
} while (false);
C2089::f2089($l0, ($l2 + 52) & 0xFFFFFFFF);
do {
$t3 = $l2 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
C2090::f2090($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C2157::f2157($l0, ($l2 + 40) & 0xFFFFFFFF);
return;
} while (false);
C2352::f2352($l0, $l2);
return;
} while (false);
C2089::f2089($l0, ($l2 + 64) & 0xFFFFFFFF);
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t5)[1]), 28);
$t6 = $l2 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l1 === 0);
if ($t7) { break 5; }
do {
$t8 = (($l2 + 4294967288) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 3);
if ($t9) { break 1; }
$t10 = (($l2 + 4294967292) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C2334::f2334($l0, ((unpack('V', $__astroCompiler_M, $t10)[1]) + 24) & 0xFFFFFFFF);
} while (false);
do {
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 255);
if ($t12) { break 1; }
C2091::f2091($l0, $l2);
} while (false);
$l1 = ($l1 + 4294967268) & 0xFFFFFFFF;
$l2 = ($l2 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t13 = $l2 + 36; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ord($__astroCompiler_M[$t13]);
if ($t14 === 0) { break 5; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 2; } else { break 5; }
} while (false);
$t15 = $l2 + 40; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C2335::f2335($l0, unpack('V', $__astroCompiler_M, $t15)[1]);
return;
} while (false);
$t16 = $l2 + 40; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C2093::f2093($l0, ((unpack('V', $__astroCompiler_M, $t16)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
C2089::f2089($l0, ($l2 + 64) & 0xFFFFFFFF);
C2353::f2353($l0, ($l2 + 16) & 0xFFFFFFFF);
return;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t17 = $l2 + 44; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l3 = ord($__astroCompiler_M[$t17]);
$l1 = (int)(($l3 === 2));
$t18 = C1013::f1013(($l1) ? 0 : (($l2 + 44) & 0xFFFFFFFF));
C2089::f2089($l0, ($l2 + 56) & 0xFFFFFFFF);
$t19 = $l1;
if ($t19) { break 2; }
$t20 = $l2 + 48; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = (($l3 & 1) === 0);
if ($t21) { continue 1; }
break;
}
C2353::f2353($l0, $l2);
return;
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
