<?php
namespace AstroPHP\Internal\Generated;
final class C964 {
public static function f964($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
$l5 = ($l2 - $l4) & 0xFFFFFFFF;
$l6 = (($l4 > $l5)) ? $l4 : $l5;
do {
do {
$t0 = ((($l4 << (1 & 31)) & 0xFFFFFFFF) < $l2);
if ($t0) { break 1; }
$l4 = $l6;
$l3 = 1;
break 2;
} while (false);
do {
do {
do {
do {
do {
$t1 = ($l2 < $l4);
if ($t1) { break 1; }
$t2 = ($l3 > $l5);
if ($t2) { break 2; }
do {
$t3 = ($l4 <= $l3);
if ($t3) { break 1; }
$l4 = 0;
break 6;
} while (false);
do {
do {
do {
do {
$t4 = ($l4 >= 4);
if ($t4) { break 1; }
$l4 = $l4;
$l5 = $l1;
$l2 = ($l1 + $l3) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = $l1;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l4;
$l4 = $l2;
$t5 = (($l4 + $l3) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) !== (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 3; }
$l1 = ($l4 + 4) & 0xFFFFFFFF;
$l2 = $l1;
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l4 = $l5;
$t8 = ($l5 > 3);
if ($t8) { continue 1; }
break;
}
$l4 = $l5;
$l5 = $l1;
$l2 = ($l1 + $l3) & 0xFFFFFFFF;
} while (false);
$l2 = $l2;
$l5 = $l5;
$l1 = $l4;
$t9 = ($l1 > 1);
if ($t9) { break 2; }
$l1 = $l1;
$l4 = $l5;
$l2 = $l2;
break 6;
} while (false);
$l4 = 0;
break 6;
} while (false);
$l4 = 0;
$t10 = $l2; if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$t11 = $l5; if ($t11 < 0 || $t11 + 2 > $__astroPHP_N) __oob($t11);
$t12 = (((ord($__astroPHP_M[$t10]) | (ord($__astroPHP_M[$t10 + 1]) << 8))) === ((ord($__astroPHP_M[$t11]) | (ord($__astroPHP_M[$t11 + 1]) << 8))));
if ($t12) { break 3; }
break 5;
} while (false);
C1871::f1871(1104704, 19, 1104924);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872(0, $l3, $l5, 1104940);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967294) & 0xFFFFFFFF;
$l4 = ($l5 + 2) & 0xFFFFFFFF;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
} while (false);
$l2 = $l2;
$l5 = $l4;
$l4 = 1;
$t13 = ($l1 === 0);
if ($t13) { break 1; }
$t14 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = $l5; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l4 = (int)(((ord($__astroPHP_M[$t14])) === (ord($__astroPHP_M[$t15]))));
} while (false);
$l2 = $l4;
$l4 = ($l2) ? $l3 : $l6;
$l3 = $l2 ^ 1;
} while (false);
$t16 = $l0 + 4; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
