<?php
namespace AstroPHP\Internal\Generated;
final class C932 {
public static function f932($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
$l8 = 0;
$l5 = $l5;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
$l5 = $l5;
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) + 4294967285) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 11; } elseif ($t1 === 2) { break 11; } elseif ($t1 === 3) { break 11; } elseif ($t1 === 4) { break 2; } elseif ($t1 === 5) { break 11; } elseif ($t1 === 6) { break 11; } elseif ($t1 === 7) { break 3; } elseif ($t1 === 8) { break 10; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 4; } elseif ($t1 === 11) { break 11; } elseif ($t1 === 12) { break 11; } elseif ($t1 === 13) { break 5; } elseif ($t1 === 14) { break 7; } elseif ($t1 === 15) { break 11; } elseif ($t1 === 16) { break 11; } elseif ($t1 === 17) { break 11; } elseif ($t1 === 18) { break 11; } elseif ($t1 === 19) { break 11; } elseif ($t1 === 20) { break 11; } elseif ($t1 === 21) { break 8; } elseif ($t1 === 22) { break 9; } else { break 11; }
} while (false);
$t2 = $l5 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (unpack('V', $__astroPHP_M, $t2)[1]) + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
C930::f930($l0, $l1, $l2, $l3, $l4, unpack('V', $__astroPHP_M, $t3)[1], $l6);
return;
} while (false);
$t4 = $l5 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l7 + 24; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l5 === 0);
if ($t6) { break 9; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t7 = $l7 + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
C931::f931($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l8 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l8;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t8 = $l8;
if ($t8) { continue 1; }
break 10;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l5 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
C932::f932($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 3;
} while (false);
$t10 = $l5 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
C932::f932($l0, $l1, $l2, $l3, $l4, ($l5 + 8) & 0xFFFFFFFF, $l6);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
$t11 = $l5 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l5 = ((unpack('V', $__astroPHP_M, $t11)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l5 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l7 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l7 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l5 === 0);
if ($t14) { break 4; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t15 = $l7 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
C932::f932($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l8 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l8;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t16 = $l8;
if ($t16) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l5 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l7 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l5 === 0);
if ($t19) { break 3; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t20 = $l7 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
C929::f929($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l8 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l8;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t21 = $l8;
if ($t21) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = $l5 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l7 + 24; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l5 === 0);
if ($t24) { break 2; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t25 = $l7 + 20; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l7 = unpack('V', $__astroPHP_M, $t25)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
C929::f929($l0, $l1, $l2, $l3, $l4, $l7, $l6);
$l8 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l8;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t26 = $l8;
if ($t26) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = $l5 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = (unpack('V', $__astroPHP_M, $t27)[1]) + 52; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l5 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l5 === 0);
if ($t29) { break 1; }
C930::f930($l0, $l1, $l2, $l3, $l4, $l5, $l6);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
