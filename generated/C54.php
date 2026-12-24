<?php
namespace AstroPHP\Internal\Generated;
final class C54 {
public static function f54($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l3 & 536870904;
if ($t0) { break 1; }
$l5 = $l2;
$l1 = $l1;
$l2 = $l0;
break 2;
} while (false);
$l3 = $l3 >> (3 & 31);
$l5 = __mul32($l3, 80);
$l6 = __mul32($l3, 140);
$t1 = C54::f54($l0, ($l0 + $l5) & 0xFFFFFFFF, ($l0 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t1;
$t2 = C54::f54($l1, ($l1 + $l5) & 0xFFFFFFFF, ($l1 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l1 = $t2;
$t3 = C54::f54($l2, ($l2 + $l5) & 0xFFFFFFFF, ($l2 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l5 = $t3;
$l1 = $l1;
$l2 = $l0;
} while (false);
$l2 = $l2;
$l3 = $l2;
do {
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
$l4 = $l1;
$t5 = $l4 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l4 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$l7 = (($l2 === $l1)) ? ((int)(($l0 < $l6))) : ((int)(($l2 < $l1)));
$l5 = $l5;
$t8 = $l5 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (int)(($l0 < $l8));
$l0 = unpack('V', $__astroPHP_M, $t9)[1];
$t11 = ($l7 !== ((($l2 === $l0)) ? $t10 : ((int)(($l2 < $l0)))));
if ($t11) { break 1; }
$l3 = ($l7 ^ ((($l1 === $l0)) ? ((int)(($l6 < $l8))) : ((int)(($l1 < $l0))))) ? $l5 : $l4;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
