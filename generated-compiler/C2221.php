<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2221 {
public static function f2221($l0, $l1) {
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
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 10; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 7; } else { break 1; }
} while (false);
C2219::f2219($l0, ($l2 + 8) & 0xFFFFFFFF);
return;
} while (false);
C2051::f2051($l0, $l2, 4);
return;
} while (false);
C2042::f2042($l0, $l2);
return;
} while (false);
C2044::f2044($l0, $l1, ($l2 + 52) & 0xFFFFFFFF);
do {
$t3 = $l2 + 36; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
C2045::f2045($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C2052::f2052($l0, ($l2 + 40) & 0xFFFFFFFF);
break 5;
} while (false);
C2344::f2344($l0, $l2);
return;
} while (false);
C2044::f2044($l0, $l1, ($l2 + 64) & 0xFFFFFFFF);
$t5 = $l2 + 48; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t5)[1]), 28);
$t6 = $l2 + 44; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l3 === 0);
if ($t7) { break 4; }
do {
$t8 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 3);
if ($t9) { break 1; }
$t10 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
C2269::f2269($l0, ((unpack('V', $__astroCompiler_M, $t10)[1]) + 24) & 0xFFFFFFFF);
} while (false);
do {
$t11 = $l1; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 255);
if ($t12) { break 1; }
C2046::f2046($l0, $l1);
} while (false);
$l3 = ($l3 + 4294967268) & 0xFFFFFFFF;
$l1 = ($l1 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t13 = $l2 + 36; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) !== 2);
if ($t14) { break 1; }
$t15 = $l2 + 40; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C333::f333(((unpack('V', $__astroCompiler_M, $t15)[1]) + 8) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
C2044::f2044($l0, $l1, ($l2 + 64) & 0xFFFFFFFF);
C2048::f2048($l0, ($l2 + 40) & 0xFFFFFFFF);
} while (false);
C2049::f2049($l0);
return;
} while (false);
C2345::f2345($l0, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
